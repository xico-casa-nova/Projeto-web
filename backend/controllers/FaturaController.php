<?php

namespace backend\controllers;

use common\models\Fatura;
use backend\models\FaturaSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class FaturaController extends Controller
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
                            'actions' => ['index', 'view', 'marcar-paga', 'anular'],
                            'allow' => true,
                            'roles' => ['admin', 'gestor'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'marcar-paga' => ['POST'],
                        'anular' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new FaturaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = Fatura::find()
            ->with(['cliente', 'evento', 'faturaLinhas'])
            ->where(['id' => $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('A fatura solicitada não existe.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionMarcarPaga($id)
    {
        $model = $this->findModel($id);

        if ($model->isEstadoAnulada()) {
            Yii::$app->session->setFlash('error', 'Não é possível marcar como paga uma fatura anulada.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->setEstadoToPaga();
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Fatura #' . $model->id . ' marcada como paga.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    public function actionAnular($id)
    {
        $model = $this->findModel($id);

        if ($model->isEstadoPaga()) {
            Yii::$app->session->setFlash('error', 'Não é possível anular uma fatura já paga.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->setEstadoToAnulada();
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Fatura #' . $model->id . ' anulada.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    protected function findModel($id)
    {
        if (($model = Fatura::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('A fatura solicitada não existe.');
    }
}
