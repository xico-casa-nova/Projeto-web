<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\LoginForm;
use common\models\Local;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['admin', 'gestor'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $totalLocais = Local::find()->count();
        $locaisAtivos = Local::find()->where(['ativo' => 1])->count();
        $totalUtilizadores = User::find()->count();
        $capacidadeTotal = (int) Local::find()->where(['ativo' => 1])->sum('capacidade_total');

        $ultimosLocais = Local::find()
            ->orderBy(['id' => SORT_DESC])
            ->limit(5)
            ->all();

        return $this->render('index', [
            'totalLocais' => $totalLocais,
            'locaisAtivos' => $locaisAtivos,
            'totalUtilizadores' => $totalUtilizadores,
            'capacidadeTotal' => $capacidadeTotal,
            'ultimosLocais' => $ultimosLocais,
        ]);
    }


    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'main-login';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            if (Yii::$app->user->can('admin') || Yii::$app->user->can('gestor')) {
                return $this->goBack();
            }

            Yii::$app->user->logout();
            $model->addError('username', 'A sua conta não tem permissão para aceder ao painel de administração.');
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
