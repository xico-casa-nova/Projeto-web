<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\QueryParamAuth;
use yii\web\UnauthorizedHttpException;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use common\models\User;
use common\models\UserDetail;

class UserController extends ActiveController
{
    public $modelClass = 'common\models\User';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'except' => ['login', 'signup'],
        ];
        return $behaviors;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['login', 'signup'], true)) {
            return;
        }

        /** @var User|null $identity */
        $identity = Yii::$app->user->identity;

        if ($identity === null || (!$identity->isAdmin() && !Yii::$app->user->can('manageUsers'))) {
            throw new ForbiddenHttpException('Não tem permissão para aceder a informações do utilizadores.');
        }
    }

    public function actionLogin()
    {
        $email = trim((string)Yii::$app->request->post('email'));
        $password = (string)Yii::$app->request->post('password');

        if ($email === '' || $password === '') {
            throw new BadRequestHttpException('Email e password são obrigatórios.');
        }

        $user = User::findOne(['email' => $email, 'status' => User::STATUS_ACTIVE]);

        if ($user && $user->validatePassword($password)) {
            return [
                'id' => $user->id,
                'email' => $user->email,
                'nome_completo' => $user->userDetail->nome_completo ?? $user->username,
                'role' => $user->getRole(),
                'token' => $user->auth_key,
            ];
        }

        throw new UnauthorizedHttpException('Email ou password inválidos.');
    }

    public function actionSignup()
    {
        $body = Yii::$app->request->bodyParams;

        $nome = trim((string)($body['nome'] ?? $body['username'] ?? ''));
        $email = trim((string)($body['email'] ?? ''));
        $password = (string)($body['password'] ?? '');

        if ($nome === '' || $email === '' || $password === '') {
            throw new BadRequestHttpException('Nome, email e password são obrigatórios.');
        }

        if (User::find()->where(['username' => $nome])->exists()) {
            Yii::$app->response->statusCode = 422;
            return ['username' => ['Esse nome de utilizador já está em uso.']];
        }

        if (User::find()->where(['email' => $email])->exists()) {
            Yii::$app->response->statusCode = 422;
            return ['email' => ['Esse email já está registado.']];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->username = $nome;
            $user->email = $email;
            $user->status = User::STATUS_ACTIVE;
            $user->generateAuthKey();
            $user->generateEmailVerificationToken();
            $user->setPassword($password);

            if (!$user->save()) {
                $transaction->rollBack();
                Yii::$app->response->statusCode = 422;
                return $user->errors;
            }

            $detail = new UserDetail();
            $detail->user_id = $user->id;
            $detail->nome_completo = $nome;
            $detail->role = UserDetail::ROLE_USER;

            if (!$detail->save()) {
                $transaction->rollBack();
                Yii::$app->response->statusCode = 422;
                return $detail->errors;
            }

            $auth = Yii::$app->authManager;
            if ($auth) {
                $userRole = $auth->getRole('user');
                if ($userRole) {
                    $auth->assign($userRole, $user->id);
                }
            }

            $transaction->commit();
            Yii::$app->response->statusCode = 201;

            return [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'nome_completo' => $detail->nome_completo,
                'role' => $detail->role,
                'token' => $user->auth_key,
            ];
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }
}