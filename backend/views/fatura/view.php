<?php

declare(strict_types=1);

use common\models\Fatura;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Fatura #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Faturas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$estadoClasse = match ($model->estado) {
    Fatura::ESTADO_PAGA => 'label-success',
    Fatura::ESTADO_PENDENTE => 'label-warning',
    Fatura::ESTADO_VENCIDA => 'label-danger',
    Fatura::ESTADO_ANULADA => 'label-default',
    default => 'label-info',
};
?>
<div class="fatura-view">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><?= Html::encode($this->title) ?></h3>
            <div class="box-tools pull-right">
                <?php if ($model->isEstadoPendente() || $model->isEstadoVencida()): ?>
                    <?= Html::a('<i class="fa fa-check"></i> Marcar como Paga', ['marcar-paga', 'id' => $model->id], [
                        'class' => 'btn btn-success btn-sm',
                        'data' => [
                            'confirm' => 'Confirmar pagamento desta fatura?',
                            'method' => 'post',
                        ],
                    ]) ?>
                    <?= Html::a('<i class="fa fa-ban"></i> Anular', ['anular', 'id' => $model->id], [
                        'class' => 'btn btn-warning btn-sm',
                        'data' => [
                            'confirm' => 'Tem a certeza que pretende anular esta fatura?',
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
                <?= Html::a('<i class="fa fa-calendar"></i> Ver Evento', ['/evento/view', 'id' => $model->evento_id], [
                    'class' => 'btn btn-info btn-sm',
                ]) ?>
                <?= Html::a('<i class="fa fa-arrow-left"></i> Voltar', ['index'], ['class' => 'btn btn-default btn-sm']) ?>
            </div>
        </div>

        <div class="box-body no-padding">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-striped table-bordered detail-view', 'style' => 'margin-bottom: 0;'],
                'attributes' => [
                    'id',
                    [
                        'label' => 'Evento',
                        'value' => ArrayHelper::getValue($model, 'evento.titulo', 'Evento #' . $model->evento_id),
                    ],
                    [
                        'label' => 'Cliente',
                        'value' => ArrayHelper::getValue($model, 'cliente.username', 'N/D'),
                    ],
                    [
                        'attribute' => 'estado',
                        'format' => 'raw',
                        'value' => Html::tag('span', Html::encode($model->displayEstado()), ['class' => 'label ' . $estadoClasse]),
                    ],
                    [
                        'attribute' => 'data_emissao',
                        'value' => !empty($model->data_emissao) ? date('d/m/Y H:i', strtotime($model->data_emissao)) : 'N/D',
                    ],
                    [
                        'attribute' => 'data_vencimento',
                        'value' => !empty($model->data_vencimento) ? date('d/m/Y', strtotime($model->data_vencimento)) : 'N/D',
                    ],
                    [
                        'attribute' => 'valor_liquido',
                        'value' => number_format((float) $model->valor_liquido, 2, ',', ' ') . ' €',
                    ],
                    [
                        'attribute' => 'valor_iva',
                        'value' => number_format((float) $model->valor_iva, 2, ',', ' ') . ' €',
                    ],
                    [
                        'attribute' => 'valor_total',
                        'format' => 'raw',
                        'value' => Html::tag('strong', number_format((float) $model->valor_total, 2, ',', ' ') . ' €'),
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title">Linhas da Fatura</h3>
        </div>
        <div class="box-body no-padding">
            <table class="table table-striped table-bordered" style="margin-bottom: 0;">
                <thead>
                    <tr>
                        <th>Descrição</th>
                        <th style="width: 140px; text-align: right;">Valor Líquido</th>
                        <th style="width: 100px; text-align: right;">IVA (%)</th>
                        <th style="width: 140px; text-align: right;">Valor IVA</th>
                        <th style="width: 140px; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model->faturaLinhas)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Esta fatura não tem linhas associadas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($model->faturaLinhas as $linha): ?>
                            <?php $totalLinha = (float) $linha->valor_pago + (float) $linha->valor_iva; ?>
                            <tr>
                                <td><?= Html::encode($linha->descricao) ?></td>
                                <td style="text-align: right;"><?= number_format((float) $linha->valor_pago, 2, ',', ' ') ?> €</td>
                                <td style="text-align: right;"><?= number_format((float) $linha->percentual_iva, 2, ',', ' ') ?>%</td>
                                <td style="text-align: right;"><?= number_format((float) $linha->valor_iva, 2, ',', ' ') ?> €</td>
                                <td style="text-align: right;"><strong><?= number_format($totalLinha, 2, ',', ' ') ?> €</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
