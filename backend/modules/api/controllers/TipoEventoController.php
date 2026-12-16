<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\QueryParamAuth;
use yii\web\ForbiddenHttpException;
use common\models\User;

class TipoEventoController extends ActiveController
{
    public $modelClass = 'common\models\TipoEvento';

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
        if (!$identity->isAdmin()) {
            throw new ForbiddenHttpException('Permissões insuficientes!');
        }
    }
}