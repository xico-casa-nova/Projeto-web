<?php

use common\models\Produto;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Serviços Extra';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="produto-index">
    <p>
        <?= Html::a('Criar Serviço Extra', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'header' => 'Ordem',
                'class' => 'yii\grid\SerialColumn',
                'headerOptions' => ['style' => 'color: #337ab7;'],
            ],
            'id',
            'nome',
            [
                'attribute' => 'categoria',
                'filter' => Produto::optsCategoria(),
                'value' => function (Produto $model) {
                    return Produto::optsCategoria()[$model->categoria] ?? $model->categoria;
                },
            ],
            [
                'attribute' => 'tipo_cobranca',
                'filter' => Produto::optsTipoCobranca(),
                'value' => function (Produto $model) {
                    return Produto::optsTipoCobranca()[$model->tipo_cobranca] ?? $model->tipo_cobranca;
                },
            ],
            [
                'attribute' => 'preco',
                'value' => function (Produto $model) {
                    return number_format((float) $model->preco, 2, ',', ' ') . ' €';
                },
            ],
            [
                'attribute' => 'ativo',
                'format' => 'raw',
                'filter' => [1 => 'Sim', 0 => 'Não'],
                'value' => function (Produto $model) {
                    return $model->ativo
                        ? Html::tag('span', 'Ativo', ['class' => 'label label-success'])
                        : Html::tag('span', 'Inativo', ['class' => 'label label-default']);
                },
            ],
            [
                'header' => 'Ações',
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Produto $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>
</div>
