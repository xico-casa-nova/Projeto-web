<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Evento;
use common\models\EventoProduto;
use common\models\Produto;
use common\models\TipoEvento;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ReservaController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'create', 'update', 'cancel', 'calcular-orcamento'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'cancel' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(?string $estado = null): string
    {
        Evento::atualizarEstadosConcluidos();

        $query = Evento::find()
            ->with(['local.localFotos', 'tipoEvento', 'eventoProdutos.produto'])
            ->where(['cliente_id' => Yii::$app->user->id]);

        $estadosValidos = Evento::optsEstado();
        $estadoAtual = ($estado !== null && array_key_exists($estado, $estadosValidos) && $estado !== Evento::ESTADO_EM_EXECUCAO)
            ? $estado
            : null;

        if ($estadoAtual !== null) {
            $query->andWhere(['estado' => $estadoAtual]);
        }

        $reservas = $query->orderBy(['criado_em' => SORT_DESC])->all();

        return $this->render('index', [
            'reservas' => $reservas,
            'estadoAtual' => $estadoAtual,
        ]);
    }

    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate(?int $local_id = null): string|Response
    {
        if (!Yii::$app->request->isPost && $local_id !== null) {
            return $this->redirect(['/site/espaco-detalhe', 'id' => $local_id]);
        }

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

            $jaOcupado = false;
            if (!empty($model->data_inicio)) {
                $dia = date('Y-m-d', strtotime($model->data_inicio));
                $model->data_inicio = $dia . ' 00:00:00';
                $model->data_fim = $dia . ' 23:59:59';

                $jaOcupado = Evento::find()
                    ->where(['local_id' => $model->local_id])
                    ->andWhere(['in', 'estado', [Evento::ESTADO_AGENDADO, Evento::ESTADO_EM_EXECUCAO]])
                    ->andWhere(['DATE(data_inicio)' => $dia])
                    ->exists();
            }

            if ($jaOcupado) {
                $model->addError('data_inicio', 'Este espaço já se encontra confirmado e reservado para a data selecionada.');
            } else {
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

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->estado !== Evento::ESTADO_RASCUNHO) {
            Yii::$app->session->setFlash('error', 'Apenas reservas pendentes podem ser editadas.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $localIdOriginal = $model->local_id;

        if ($model->load(Yii::$app->request->post())) {
            $model->cliente_id = (int) Yii::$app->user->id;
            $model->local_id = $localIdOriginal;
            $model->estado = Evento::ESTADO_RASCUNHO;

            $jaOcupado = false;
            if (!empty($model->data_inicio)) {
                $dia = date('Y-m-d', strtotime($model->data_inicio));
                $model->data_inicio = $dia . ' 00:00:00';
                $model->data_fim = $dia . ' 23:59:59';

                $jaOcupado = Evento::find()
                    ->where(['local_id' => $model->local_id])
                    ->andWhere(['in', 'estado', [Evento::ESTADO_AGENDADO, Evento::ESTADO_EM_EXECUCAO]])
                    ->andWhere(['!=', 'id', $model->id])
                    ->andWhere(['DATE(data_inicio)' => $dia])
                    ->exists();
            }

            if ($jaOcupado) {
                $model->addError('data_inicio', 'Este espaço já se encontra confirmado e reservado para a data selecionada.');
            } else {
                $servicosIds = Yii::$app->request->post('servicos_extra', []);
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($model->save()) {
                        EventoProduto::deleteAll(['evento_id' => $model->id]);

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
                        Yii::$app->session->setFlash('success', 'Reserva atualizada com sucesso.');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                    $transaction->rollBack();
                } catch (\Throwable $e) {
                    if ($transaction->isActive) {
                        $transaction->rollBack();
                    }
                    throw $e;
                }
            }
        }

        $tiposEvento = ArrayHelper::map(
            TipoEvento::find()->orderBy(['nome' => SORT_ASC])->all(),
            'id',
            'nome'
        );

        $servicosExtra = Produto::find()
            ->where(['ativo' => 1])
            ->orderBy(['categoria' => SORT_ASC, 'nome' => SORT_ASC])
            ->all();

        $servicosSelecionados = array_map(
            static fn(EventoProduto $ep): int => (int) $ep->produto_id,
            $model->eventoProdutos
        );

        return $this->render('update', [
            'model' => $model,
            'tiposEvento' => $tiposEvento,
            'servicosExtra' => $servicosExtra,
            'servicosSelecionados' => $servicosSelecionados,
        ]);
    }

    public function actionCancel(int $id): Response
    {
        $model = $this->findModel($id);

        if ($model->estado !== Evento::ESTADO_RASCUNHO) {
            Yii::$app->session->setFlash('error', 'Apenas reservas pendentes podem ser canceladas.');
            return $this->redirect(['index']);
        }

        $model->estado = Evento::ESTADO_CANCELADO;
        $model->save(false);
        Yii::$app->session->setFlash('success', 'Pedido de reserva cancelado com sucesso.');

        return $this->redirect(['index']);
    }

    public function actionCalcularOrcamento(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $request = Yii::$app->request;
        $localId = (int) $request->post('local_id', 0);
        $tipoEventoId = (int) $request->post('tipo_evento_id', 0);
        $convidados = (int) $request->post('num_estimado_pessoas', 0);
        $servicosIds = $request->post('servicos_extra', []);

        return Evento::calcularOrcamentos(
            $localId,
            $convidados,
            is_array($servicosIds) ? $servicosIds : [],
            $tipoEventoId
        );
    }

    protected function findModel(int $id): Evento
    {
        $model = Evento::find()
            ->with(['local.localFotos', 'tipoEvento', 'eventoProdutos.produto'])
            ->where(['id' => $id, 'cliente_id' => Yii::$app->user->id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('A reserva solicitada não foi encontrada.');
        }

        return $model;
    }
}
