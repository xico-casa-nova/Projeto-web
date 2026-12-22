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

    <?php if (!empty(Yii::$app->request->queryParams['EventoSearch'])): ?>
        <p>
            <?= Html::a('Ver todos os eventos', ['index'], ['class' => 'btn btn-default btn-sm']) ?>
        </p>
    <?php endif; ?>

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
                'attribute' => 'estado',
                'label' => 'Estado',
                'format' => 'raw',
                'filter' => Evento::optsEstado(),
                'value' => function (Evento $model) {
                    $labelClass = match ($model->estado) {
                        Evento::ESTADO_RASCUNHO => 'label-warning',
                        Evento::ESTADO_AGENDADO => 'label-success',
                        Evento::ESTADO_EM_EXECUCAO => 'label-info',
                        Evento::ESTADO_CONCLUIDO => 'label-default',
                        Evento::ESTADO_CANCELADO => 'label-danger',
                        Evento::ESTADO_RECUSADO => 'label-danger',
                        default => 'label-primary',
                    };

                    return Html::tag('span', Html::encode($model->displayEstado()), [
                        'class' => 'label ' . $labelClass,
                    ]);
                },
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
