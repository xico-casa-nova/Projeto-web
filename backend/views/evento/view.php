<?php

declare(strict_types=1);

use common\models\Evento;
use common\models\Produto;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->titulo ?: ('Evento #' . $model->id);
$this->params['breadcrumbs'][] = ['label' => 'Eventos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$estadoTexto = method_exists($model, 'displayEstado') ? $model->displayEstado() : (string)$model->estado;
$estadoClasse = match ((string)$model->estado) {
    Evento::ESTADO_AGENDADO, Evento::ESTADO_CONCLUIDO, 'confirmado', 'aprovado' => 'label-success',
    Evento::ESTADO_RASCUNHO, Evento::ESTADO_EM_EXECUCAO, 'pendente' => 'label-warning',
    Evento::ESTADO_CANCELADO, 'rejeitado' => 'label-danger',
    default => 'label-info',
};

$tipoEvento = $model->tipoEvento ?? null;
$tipoEventoNome = $tipoEvento !== null
    ? (ArrayHelper::getValue($tipoEvento, 'nome') ?? ArrayHelper::getValue($tipoEvento, 'designacao') ?? ArrayHelper::getValue($tipoEvento, 'titulo') ?? 'N/D')
    : 'N/D';

$moradaPartes = array_filter([
    ArrayHelper::getValue($model, 'local.morada'),
    ArrayHelper::getValue($model, 'local.cidade'),
]);
$moradaCompleta = !empty($moradaPartes) ? implode(', ', $moradaPartes) : 'N/D';

$produtos = $model->produtos ?? [];
$categorias = Produto::optsCategoria();
$tiposCobranca = Produto::optsTipoCobranca();

if (empty($produtos)) {
    $servicosExtraHtml = Html::tag('span', 'Nenhum serviço extra selecionado', ['class' => 'text-muted']);
} else {
    $itens = [];
    foreach ($produtos as $produto) {
        $categoria = $categorias[$produto->categoria] ?? $produto->categoria;
        $cobranca = $tiposCobranca[$produto->tipo_cobranca] ?? $produto->tipo_cobranca;
        $preco = number_format((float) $produto->preco, 2, ',', ' ') . ' €';
        $itens[] = Html::tag(
            'li',
            Html::encode($produto->nome)
                . ' <span class="text-muted">(' . Html::encode($categoria) . ' · ' . Html::encode($cobranca) . ' · ' . $preco . ')</span>',
            ['style' => 'margin-bottom: 4px;']
        );
    }
    $servicosExtraHtml = Html::tag('ul', implode('', $itens), ['class' => 'list-unstyled', 'style' => 'margin-bottom: 0;']);
}
?>
<div class="evento-view">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Detalhes do Evento</h3>
            <div class="box-tools pull-right">
                <?php if ($model->estado === Evento::ESTADO_RASCUNHO): ?>
                    <?= Html::a('<i class="fa fa-check"></i> Aprovar', ['aprovar', 'id' => $model->id], [
                        'class' => 'btn btn-success btn-sm',
                        'data' => [
                            'confirm' => 'Aprovar este pedido? Outros pedidos pendentes para o mesmo espaço e dia serão cancelados.',
                            'method' => 'post',
                        ],
                    ]) ?>
                    <?= Html::a('<i class="fa fa-times"></i> Recusar', ['recusar', 'id' => $model->id], [
                        'class' => 'btn btn-warning btn-sm',
                        'data' => [
                            'confirm' => 'Tem a certeza que pretende recusar este pedido?',
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
                <?php if ($faturaExistente !== null): ?>
                    <?= Html::a('<i class="fa fa-file-text-o"></i> Ver Fatura', ['/fatura/view', 'id' => $faturaExistente->id], [
                        'class' => 'btn btn-info btn-sm',
                    ]) ?>
                <?php elseif ($model->estado === Evento::ESTADO_AGENDADO): ?>
                    <?= Html::a('<i class="fa fa-file-text-o"></i> Emitir Fatura', ['emitir-fatura', 'id' => $model->id], [
                        'class' => 'btn btn-primary btn-sm',
                        'data' => [
                            'confirm' => 'Emitir fatura para este evento aprovado?',
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
                <?= Html::a('<i class="fa fa-arrow-left"></i> Voltar', ['index'], ['class' => 'btn btn-default btn-sm']) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Eliminar', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Tem a certeza que pretende eliminar este evento?',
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
                    [
                        'label' => 'Cliente',
                        'value' => ArrayHelper::getValue($model, 'cliente.username', 'N/D'),
                    ],
                    [
                        'label' => 'Espaço',
                        'value' => ArrayHelper::getValue($model, 'local.nome', 'N/D'),
                    ],
                    [
                        'label' => 'Morada',
                        'value' => $moradaCompleta,
                    ],
                    [
                        'label' => 'Tipo de Evento',
                        'value' => $tipoEventoNome,
                    ],
                    [
                        'attribute' => 'titulo',
                        'label' => 'Título',
                    ],
                    [
                        'attribute' => 'descricao',
                        'label' => 'Descrição',
                        'format' => 'ntext',
                    ],
                    [
                        'attribute' => 'num_estimado_pessoas',
                        'label' => 'Nº Estimado de Pessoas',
                        'value' => $model->num_estimado_pessoas . ' pessoas',
                    ],
                    [
                        'label' => 'Data do Evento',
                        'value' => !empty($model->data_inicio) ? date('d/m/Y', strtotime($model->data_inicio)) : 'N/D',
                    ],
                    [
                        'label' => 'Serviços Extra',
                        'format' => 'raw',
                        'value' => $servicosExtraHtml,
                    ],
                    [
                        'attribute' => 'estado',
                        'label' => 'Estado',
                        'format' => 'raw',
                        'value' => Html::tag('span', Html::encode($estadoTexto), ['class' => 'label ' . $estadoClasse]),
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
