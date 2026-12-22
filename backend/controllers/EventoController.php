<?php

namespace backend\controllers;

use common\models\Evento;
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
                            'actions' => ['index', 'view'],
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
        return $this->render('view', [
            'model' => $this->findModel($id),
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

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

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
