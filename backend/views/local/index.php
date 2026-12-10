<?php

use common\models\Local;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->title = 'Locals';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="local-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Local', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel ?? null,
        'columns' => [
            [
                'header' => 'Ordem',
                'class' => 'yii\grid\SerialColumn',
                'headerOptions' => ['style' => 'color: #337ab7;'],
            ],
            'nome',
            'descricao:ntext',
            [
                'attribute' => 'foto_capa_url',
                'label' => 'Foto de Capa',
                'format' => 'raw',
                'filter' => false,
                'value' => function (Local $model) {
                    if (empty($model->foto_capa_url)) {
                        return '<span class="text-muted">Sem imagem</span>';
                    }

                    return Html::img($model->foto_capa_url, [
                        'alt' => $model->nome,
                        'style' => 'width: 80px; height: 60px; object-fit: cover; border-radius: 4px;',
                    ]);
                },
            ],
            'morada:ntext',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Local $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
