<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\auth\QueryParamAuth;
use yii\web\UnauthorizedHttpException;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use common\models\User;
use common\models\UserDetail;

class UserController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'except' => ['login', 'signup'],
        ];

        return $behaviors;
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

    public function actionLogout()
    {
        /** @var User|null $user */
        $user = Yii::$app->user->identity;

        if ($user === null) {
            throw new UnauthorizedHttpException('Utilizador não Logado');
        }

        $user->generateAuthKey();

        if ($user->save(false, ['auth_key'])) {
            return [
                'status' => 'ok',
                'message' => 'Sessão terminada com sucesso.',
            ];
        }

        throw new ServerErrorHttpException('Não foi possível terminar a sessão.');
    }
}