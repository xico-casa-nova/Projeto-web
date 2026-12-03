<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Evento;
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
                        'actions' => ['index', 'create'],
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
            ->with(['local.localFotos', 'tipoEvento'])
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
            if (is_array($servicosIds) && !empty($servicosIds)) {
                $servicos = Produto::find()
                    ->where(['id' => array_map('intval', $servicosIds), 'ativo' => 1])
                    ->all();
                if (!empty($servicos)) {
                    $linhas = array_map(
                        static fn(Produto $p): string => '- ' . $p->nome . ' (' . Yii::$app->formatter->asCurrency($p->preco, 'EUR') . ')',
                        $servicos
                    );
                    $blocoServicos = "Serviços extra selecionados:\n" . implode("\n", $linhas);
                    $model->descricao = trim(($model->descricao ? $model->descricao . "\n\n" : '') . $blocoServicos);
                }
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Reserva submetida com sucesso! Aguarde confirmação.');
                return $this->redirect(['index']);
            }
        }

        if (empty($model->local_id)) {
            Yii::$app->session->setFlash('info', 'Selecione primeiro um espaço para efetuar a reserva.');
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
}
