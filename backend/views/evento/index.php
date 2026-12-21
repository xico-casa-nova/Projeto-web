<?php

use common\models\Evento;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->title = 'Eventos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evento-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel ?? null,
        'columns' => [
            [
                'header' => 'Ordem',
                'class' => 'yii\grid\SerialColumn',
                'headerOptions' => ['style' => 'color: #337ab7;'],
            ],
            [
                'attribute' => 'cliente_id',
                'label' => 'Cliente',
                'value' => function ($model) {
                    return $model->cliente->username ?? '(Sem cliente)';
                },
            ],
            [
                'attribute' => 'local_id',
                'label' => 'Local',
                'value' => function ($model) {
                    return $model->local->nome ?? '(Sem local)';
                },
            ],
            [
                'attribute' => 'tipo_evento_id',
                'label' => 'Tipo de Evento',
                'value' => function ($model) {
                    return $model->tipoEvento->nome ?? '(Sem tipo)';
                },
            ],
            [
                'attribute' => 'titulo',
                'label' => 'Título',
            ],
            [
                'header' => 'Ações',
                'class' => ActionColumn::class,
                'template' => '{view} {delete}',
                'urlCreator' => function ($action, Evento $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
