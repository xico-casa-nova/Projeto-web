<?php

use common\models\TipoEvento;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->title = 'Tipos de Evento';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipo-evento-index">

    <p>
        <?= Html::a('Criar Tipo de Evento', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'nome',
            'descricao:ntext',
            'preco_base_pessoa',
            'ativo',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, TipoEvento $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
