<?php

namespace backend\modules\api\controllers;

use common\models\Local;
use common\models\LocalFoto;
use yii\filters\auth\QueryParamAuth;
use yii\rest\ActiveController;
use yii\web\NotFoundHttpException;

class LocalFotoController extends ActiveController
{
    public $modelClass = 'common\models\LocalFoto';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
        ];
        return $behaviors;
    }

    public function actionPorLocal($id)
    {
        $local = Local::findOne($id);
        if ($local === null) {
            throw new NotFoundHttpException('Local não encontrado.');
        }

        return LocalFoto::find()
            ->where(['local_id' => $local->id])
            ->orderBy(['ordem' => SORT_ASC])
            ->all();
    }
}
