<?php

namespace frontend\controllers;

use common\models\Fatura;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class FaturaController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionView($id)
    {
        $model = Fatura::find()
            ->with(['cliente', 'evento', 'faturaLinhas'])
            ->where([
                'id' => $id,
                'cliente_id' => Yii::$app->user->id,
            ])
            ->andWhere(['!=', 'estado', Fatura::ESTADO_ANULADA])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Fatura não encontrada.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }
}
