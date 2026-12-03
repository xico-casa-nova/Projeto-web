<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use backend\modules\api\components\CustomAuth;
use common\models\User;
use yii\filters\auth\QueryParamAuth;

class LocalController extends ActiveController
{
    public $modelClass = 'common\models\Local';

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

        if ($identity === null) {
            throw new ForbiddenHttpException('Acesso negado.');
        }
        if (in_array($action, ['index', 'view'], true)) {
            return;
        }
        if (in_array($action, ['create', 'update'], true)) {
            if (!$identity->isAdmin() && !Yii::$app->user->can('manageLocations')) {
                throw new ForbiddenHttpException('Permissões insuficientes!');
            }
        }
        if ($action === 'delete') {
            if (!$identity->isAdmin()) {
                throw new ForbiddenHttpException('Permissões insuficientes!');
            }
        }
    }
}
