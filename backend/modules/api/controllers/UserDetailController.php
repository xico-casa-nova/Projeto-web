<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\QueryParamAuth;
use yii\web\ForbiddenHttpException;
use common\models\User;

class UserDetailController extends ActiveController
{
    public $modelClass = 'common\models\UserDetail';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
        ];
        return $behaviors;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        /** @var User|null $identity */
        $identity = Yii::$app->user->identity;

        if ($identity === null || (!$identity->isAdmin() && !Yii::$app->user->can('manageUsers'))) {
            throw new ForbiddenHttpException('Não tem permissões para aceder aos detalhes dos utilizadores.');
        }
    }
}
