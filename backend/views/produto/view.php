<?php

use common\models\Produto;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Serviços Extra', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="produto-view">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Detalhes do Serviço Extra</h3>
            <div class="box-tools pull-right">
                <?= Html::a('<i class="fa fa-pencil"></i> Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
                <?= Html::a('<i class="fa fa-arrow-left"></i> Voltar', ['index'], ['class' => 'btn btn-default btn-sm']) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Eliminar', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Tem a certeza que pretende eliminar este serviço extra?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>

        <div class="box-body no-padding">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-striped table-bordered detail-view', 'style' => 'margin-bottom: 0;'],
                'attributes' => [
                    'id',
                    'nome',
                    [
                        'attribute' => 'categoria',
                        'value' => Produto::optsCategoria()[$model->categoria] ?? $model->categoria,
                    ],
                    [
                        'attribute' => 'tipo_cobranca',
                        'value' => Produto::optsTipoCobranca()[$model->tipo_cobranca] ?? $model->tipo_cobranca,
                    ],
                    [
                        'attribute' => 'preco',
                        'value' => number_format((float) $model->preco, 2, ',', ' ') . ' €',
                    ],
                    [
                        'attribute' => 'ativo',
                        'format' => 'raw',
                        'value' => $model->ativo
                            ? Html::tag('span', 'Ativo', ['class' => 'label label-success'])
                            : Html::tag('span', 'Inativo', ['class' => 'label label-default']),
                    ],
                    [
                        'attribute' => 'criado_em',
                        'value' => !empty($model->criado_em) ? date('d/m/Y H:i', strtotime($model->criado_em)) : 'N/D',
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
