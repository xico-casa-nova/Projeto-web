<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\QueryParamAuth;
use yii\web\NotFoundHttpException;
use common\models\Evento;
use common\models\EventoProduto;

class EventoController extends ActiveController
{
    public $modelClass = 'common\models\Evento';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update']);
        return $actions;
    }

    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new Evento();
        $model->load($request->getBodyParams(), '');

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$model->save()) {
                $transaction->rollBack();
                Yii::$app->response->statusCode = 422;
                return $model->errors;
            }

            $produtosIds = $request->getBodyParam('produtos', []);
            if (is_array($produtosIds)) {
                foreach ($produtosIds as $produtoId) {
                    $eventoProduto = new EventoProduto();
                    $eventoProduto->evento_id = $model->id;
                    $eventoProduto->produto_id = (int) $produtoId;
                    if ($eventoProduto->hasAttribute('quantidade')) {
                        $eventoProduto->quantidade = 1;
                    }
                    if (!$eventoProduto->save()) {
                        $transaction->rollBack();
                        Yii::$app->response->statusCode = 422;
                        return $eventoProduto->errors;
                    }
                }
            }

            $transaction->commit();
            Yii::$app->response->statusCode = 201;
            return $model;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionUpdate($id)
    {
        $model = Evento::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Evento não encontrado.');
        }

        if ($model->estado !== 'pendente') {
            Yii::$app->response->statusCode = 422;
            return ['estado' => ['Só é possível editar reservas pendentes.']];
        }

        $bodyParams = Yii::$app->request->getBodyParams();
        unset(
            $bodyParams['id'],
            $bodyParams['cliente_id'],
            $bodyParams['estado'],
            $bodyParams['taxa_fixa_organizacao'],
            $bodyParams['taxa_plataforma_percentual']
        );

        $model->load($bodyParams, '');

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$model->save()) {
                $transaction->rollBack();
                Yii::$app->response->statusCode = 422;
                return $model->errors;
            }

            if (array_key_exists('produtos', $bodyParams) && is_array($bodyParams['produtos'])) {
                EventoProduto::deleteAll(['evento_id' => $model->id]);

                $produtosIds = array_unique(array_map('intval', $bodyParams['produtos']));
                foreach ($produtosIds as $produtoId) {
                    if ($produtoId <= 0) {
                        continue;
                    }
                    $eventoProduto = new EventoProduto();
                    $eventoProduto->evento_id = $model->id;
                    $eventoProduto->produto_id = $produtoId;
                    if ($eventoProduto->hasAttribute('quantidade')) {
                        $eventoProduto->quantidade = 1;
                    }
                    if (!$eventoProduto->save()) {
                        $transaction->rollBack();
                        Yii::$app->response->statusCode = 422;
                        return $eventoProduto->errors;
                    }
                }
            }

            $transaction->commit();
            $model->refresh();
            Yii::$app->response->statusCode = 200;
            return $model;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionProdutos($id)
    {
        $evento = Evento::findOne($id);
        if (!$evento) {
            throw new NotFoundHttpException('Evento não encontrado.');
        }

        return $evento->produtos;
    }
}
