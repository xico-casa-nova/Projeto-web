<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Evento;
use common\models\EventoProduto;
use common\models\Local;
use common\models\Produto;
use common\models\TipoEvento;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\Response;

/**
 * ReservaController gere a criação e listagem de reservas de eventos no front-office.
 */
class ReservaController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'create', 'calcular-orcamento'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Lista as reservas do utilizador autenticado.
     */
    public function actionIndex(): string
    {
        $reservas = Evento::find()
            ->with(['local.localFotos', 'tipoEvento', 'eventoProdutos.produto'])
            ->where(['cliente_id' => Yii::$app->user->id])
            ->orderBy(['criado_em' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'reservas' => $reservas,
        ]);
    }

   
    public function actionCreate(?int $local_id = null): string|Response
    {
        $model = new Evento();
        $model->cliente_id = (int) Yii::$app->user->id;
        $model->estado = Evento::ESTADO_RASCUNHO;

        if ($local_id !== null) {
            $model->local_id = $local_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->cliente_id = (int) Yii::$app->user->id;
            $model->estado = Evento::ESTADO_RASCUNHO;

            if ($local_id !== null && empty($model->local_id)) {
                $model->local_id = $local_id;
            }

            if (!empty($model->data_inicio)) {
                $dia = date('Y-m-d', strtotime($model->data_inicio));
                $model->data_inicio = $dia . ' 00:00:00';
                $model->data_fim = $dia . ' 23:59:59';
            }

            $servicosIds = Yii::$app->request->post('servicos_extra', []);
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    if (is_array($servicosIds) && !empty($servicosIds)) {
                        $servicos = Produto::find()
                            ->where(['id' => array_map('intval', $servicosIds), 'ativo' => 1])
                            ->all();

                        foreach ($servicos as $servico) {
                            $ep = new EventoProduto();
                            $ep->evento_id = $model->id;
                            $ep->produto_id = $servico->id;
                            $ep->save(false);
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['index']);
                }
                $transaction->rollBack();
            } catch (\Throwable $e) {
                if ($transaction->isActive) {
                    $transaction->rollBack();
                }
                throw $e;
            }
        }

        if (empty($model->local_id)) {
            return $this->redirect(['/site/espacos']);
        }

        $tiposEvento = ArrayHelper::map(
            TipoEvento::find()->orderBy(['nome' => SORT_ASC])->all(),
            'id',
            'nome'
        );

        return $this->render('create', [
            'model' => $model,
            'tiposEvento' => $tiposEvento,
        ]);
    }

    /**
     * Endpoint JSON que delega o cálculo da estimativa ao Model Evento.
     */
    public function actionCalcularOrcamento(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $request = Yii::$app->request;
        $localId = (int) $request->post('local_id', 0);
        $convidados = (int) $request->post('num_estimado_pessoas', 0);
        $servicosIds = $request->post('servicos_extra', []);

        return Evento::calcularOrcamentos(
            $localId,
            $convidados,
            is_array($servicosIds) ? $servicosIds : []
        );
    }
}
