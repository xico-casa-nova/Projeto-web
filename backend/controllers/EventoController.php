<?php

namespace backend\controllers;

use common\models\Evento;
use common\models\Fatura;
use backend\models\EventoSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class EventoController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'actions' => ['index', 'view', 'emitir-fatura'],
                            'allow' => true,
                            'roles' => ['admin', 'gestor'],
                        ],
                        [
                            'actions' => ['aprovar'],
                            'allow' => true,
                            'roles' => ['accessBackend'],
                        ],
                        [
                            'actions' => ['recusar'],
                            'allow' => true,
                            'roles' => ['rejectEventRequest'],
                        ],
                        [
                            'actions' => ['delete'],
                            'allow' => true,
                            'roles' => ['deleteEvent'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                        'aprovar' => ['POST'],
                        'recusar' => ['POST'],
                        'emitir-fatura' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        Evento::atualizarEstadosConcluidos();

        $searchModel = new EventoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $faturaExistente = Fatura::find()
            ->where(['evento_id' => $model->id])
            ->andWhere(['!=', 'estado', Fatura::ESTADO_ANULADA])
            ->one();

        return $this->render('view', [
            'model' => $model,
            'faturaExistente' => $faturaExistente,
        ]);
    }

    public function actionAprovar($id)
    {
        $model = $this->findModel($id);

        if ($model->estado !== Evento::ESTADO_RASCUNHO) {
            Yii::$app->session->setFlash('error', 'Apenas pedidos pendentes podem ser aprovados.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $dia = date('Y-m-d', strtotime($model->data_inicio));

        $jaOcupado = Evento::find()
            ->where(['local_id' => $model->local_id])
            ->andWhere(['in', 'estado', [Evento::ESTADO_AGENDADO, Evento::ESTADO_EM_EXECUCAO]])
            ->andWhere(['!=', 'id', $model->id])
            ->andWhere(['DATE(data_inicio)' => $dia])
            ->exists();

        if ($jaOcupado) {
            Yii::$app->session->setFlash('error', 'Já existe uma reserva confirmada para este espaço na data selecionada.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->estado = Evento::ESTADO_AGENDADO;
        $model->save(false);

        Evento::updateAll(
            ['estado' => Evento::ESTADO_RECUSADO],
            [
                'and',
                ['local_id' => $model->local_id],
                ['estado' => Evento::ESTADO_RASCUNHO],
                ['DATE(data_inicio)' => $dia],
                ['!=', 'id', $model->id],
            ]
        );

        Yii::$app->session->setFlash('success', 'Reserva aprovada com sucesso. Outros pedidos pendentes para o mesmo espaço e dia foram recusados automaticamente.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    public function actionRecusar($id)
    {
        $model = $this->findModel($id);

        if ($model->estado !== Evento::ESTADO_RASCUNHO) {
            Yii::$app->session->setFlash('error', 'Apenas pedidos pendentes podem ser recusados.');
            return $this->redirect(['index']);
        }

        $model->estado = Evento::ESTADO_RECUSADO;
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Pedido de reserva recusado.');
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    public function actionEmitirFatura($id)
    {
        $model = $this->findModel($id);

        try {
            $fatura = Fatura::gerarAPartirDeEvento($model);
            Yii::$app->session->setFlash('success', 'Fatura #' . $fatura->id . ' emitida com sucesso.');
            return $this->redirect(['/fatura/view', 'id' => $fatura->id]);
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['view', 'id' => $model->id]);
        }
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (\common\models\Fatura::find()->where(['evento_id' => $model->id])->exists()) {
            Yii::$app->session->setFlash('error', 'Não é possível eliminar este evento porque já tem uma fatura associada.');
            return $this->redirect(['index']);
        }

        $model->delete();

        Yii::$app->session->setFlash('success', 'Evento eliminado com sucesso.');
        return $this->redirect(['index']);
    }


    protected function findModel($id)
    {
        if (($model = Evento::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
