<?php

use common\models\Fatura;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->title = 'Faturas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fatura-index">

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
            [
                'attribute' => 'evento_id',
                'label' => 'Evento',
                'value' => function (Fatura $model) {
                    return $model->evento->titulo ?? ('Evento #' . $model->evento_id);
                },
            ],
            [
                'attribute' => 'cliente_id',
                'label' => 'Cliente',
                'value' => function (Fatura $model) {
                    return $model->cliente->username ?? '(Sem cliente)';
                },
            ],
            [
                'attribute' => 'estado',
                'label' => 'Estado',
                'format' => 'raw',
                'filter' => Fatura::optsEstado(),
                'value' => function (Fatura $model) {
                    $labelClass = match ($model->estado) {
                        Fatura::ESTADO_PAGA => 'label-success',
                        Fatura::ESTADO_PENDENTE => 'label-warning',
                        Fatura::ESTADO_VENCIDA => 'label-danger',
                        Fatura::ESTADO_ANULADA => 'label-default',
                        default => 'label-info',
                    };

                    return Html::tag('span', Html::encode($model->displayEstado()), [
                        'class' => 'label ' . $labelClass,
                    ]);
                },
            ],
            [
                'attribute' => 'valor_liquido',
                'label' => 'Valor Líquido',
                'value' => function (Fatura $model) {
                    return number_format((float) $model->valor_liquido, 2, ',', ' ') . ' €';
                },
            ],
            [
                'attribute' => 'valor_iva',
                'label' => 'IVA',
                'value' => function (Fatura $model) {
                    return number_format((float) $model->valor_iva, 2, ',', ' ') . ' €';
                },
            ],
            [
                'attribute' => 'valor_total',
                'label' => 'Total',
                'format' => 'raw',
                'value' => function (Fatura $model) {
                    return Html::tag('strong', number_format((float) $model->valor_total, 2, ',', ' ') . ' €');
                },
            ],
            [
                'attribute' => 'data_vencimento',
                'label' => 'Vencimento',
                'value' => function (Fatura $model) {
                    return !empty($model->data_vencimento) ? date('d/m/Y', strtotime($model->data_vencimento)) : 'N/D';
                },
            ],
            [
                'header' => 'Ações',
                'class' => ActionColumn::className(),
                'template' => '{view}',
                'urlCreator' => function ($action, Fatura $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
