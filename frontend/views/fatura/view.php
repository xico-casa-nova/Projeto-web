<?php

declare(strict_types=1);

use common\models\Fatura;
use yii\helpers\Html;

$this->title = 'Fatura #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'As Minhas Reservas', 'url' => ['/reserva/index']];
$this->params['breadcrumbs'][] = $this->title;

$badgeStyle = match ($model->estado) {
    Fatura::ESTADO_PAGA => 'background-color: #2d6a4f; color: #ffffff;',
    Fatura::ESTADO_PENDENTE => 'background-color: #b45309; color: #ffffff;',
    Fatura::ESTADO_VENCIDA => 'background-color: #991b1b; color: #ffffff;',
    Fatura::ESTADO_ANULADA => 'background-color: #4b5563; color: #ffffff;',
    default => 'background-color: var(--burgundy); color: #ffffff;',
};
?>
<style>
@media print {
    header, footer, nav, .d-print-none, .breadcrumb {
        display: none !important;
    }
    body {
        background-color: #ffffff !important;
    }
    .fatura-container {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
    }
    .fatura-card {
        box-shadow: none !important;
        border: 1px solid #e5e7eb !important;
    }
}
</style>

<div class="fatura-container container-xxl py-5 mt-4" style="max-width: 1360px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 d-print-none">
        <?= Html::a('← Voltar às Reservas', ['/reserva/index'], [
            'class' => 'btn btn-outline-burgundy btn-sm d-inline-flex align-items-center justify-content-center',
            'style' => 'min-height: 42px; padding: 0 20px; border-radius: 8px; font-weight: 600;',
        ]) ?>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-burgundy btn-sm d-inline-flex align-items-center justify-content-center" style="min-height: 42px; padding: 0 20px; border-radius: 8px; font-weight: 600;" onclick="window.print()">
                Imprimir
            </button>
            <button type="button" id="btn-download-pdf" class="btn btn-burgundy btn-sm d-inline-flex align-items-center justify-content-center" style="min-height: 42px; padding: 0 22px; border-radius: 8px; font-weight: 600;">
                Descarregar PDF
            </button>
        </div>
    </div>

    <article id="fatura-documento" class="fatura-card card border-0 shadow-sm overflow-hidden" style="background-color: var(--card-bg); border-radius: 12px;">
        <div style="height: 6px; background-color: var(--burgundy);"></div>

        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-3 mb-3" style="border-bottom: 1px solid rgba(31, 25, 22, 0.12);">
                <div>
                    <h1 class="font-serif h2 fw-bold mb-1" style="color: var(--burgundy); line-height: 1.1;">
                        EventLink
                    </h1>
                    <p class="mb-0 small text-uppercase fw-semibold" style="color: var(--text-dark); letter-spacing: 0.08em; opacity: 0.75;">
                        Fatura #<?= Html::encode($model->id) ?>
                    </p>
                </div>

                <div class="text-md-end">
                    <span class="badge text-uppercase px-3 py-2" style="<?= $badgeStyle ?> font-size: 0.85rem; letter-spacing: 0.04em; border-radius: 6px;">
                        <?= Html::encode($model->displayEstado()) ?>
                    </span>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-2 h-100" style="background-color: var(--bg-color); color: var(--text-dark);">
                        <h6 class="text-uppercase small fw-bold mb-2" style="color: var(--burgundy); letter-spacing: 0.05em;">
                            Dados do Cliente
                        </h6>
                        <p class="mb-1 fw-bold"><?= Html::encode($model->cliente->username ?? 'N/D') ?></p>
                        <?php if (!empty($model->cliente->email)): ?>
                            <p class="mb-0 small opacity-75"><?= Html::encode($model->cliente->email) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded-2 h-100" style="background-color: var(--bg-color); color: var(--text-dark);">
                        <h6 class="text-uppercase small fw-bold mb-2" style="color: var(--burgundy); letter-spacing: 0.05em;">
                            Detalhes da Fatura
                        </h6>
                        <ul class="list-unstyled small mb-0" style="line-height: 1.65;">
                            <li><strong>Evento:</strong> <?= Html::encode($model->evento->titulo ?? ('Evento #' . $model->evento_id)) ?></li>
                            <li><strong>Data de Emissão:</strong> <?= !empty($model->data_emissao) ? date('d/m/Y H:i', strtotime($model->data_emissao)) : 'N/D' ?></li>
                            <li><strong>Data de Vencimento:</strong> <?= !empty($model->data_vencimento) ? date('d/m/Y', strtotime($model->data_vencimento)) : 'N/D' ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="table-responsive mb-3">
                <table class="table align-middle mb-0" style="border-color: rgba(31, 25, 22, 0.12);">
                    <thead>
                        <tr style="background-color: var(--bg-color); color: var(--burgundy);">
                            <th class="py-2 px-3 small text-uppercase fw-bold" style="letter-spacing: 0.04em;">Descrição</th>
                            <th class="py-2 px-3 small text-uppercase fw-bold text-end" style="width: 150px; letter-spacing: 0.04em;">Líquido</th>
                            <th class="py-2 px-3 small text-uppercase fw-bold text-end" style="width: 110px; letter-spacing: 0.04em;">IVA (%)</th>
                            <th class="py-2 px-3 small text-uppercase fw-bold text-end" style="width: 140px; letter-spacing: 0.04em;">Valor IVA</th>
                            <th class="py-2 px-3 small text-uppercase fw-bold text-end" style="width: 150px; letter-spacing: 0.04em;">Total</th>
                        </tr>
                    </thead>
                    <tbody style="color: var(--text-dark);">
                        <?php foreach ($model->faturaLinhas as $linha): ?>
                            <?php $totalLinha = (float) $linha->valor_pago + (float) $linha->valor_iva; ?>
                            <tr>
                                <td class="py-2 px-3"><?= Html::encode($linha->descricao) ?></td>
                                <td class="py-2 px-3 text-end"><?= number_format((float) $linha->valor_pago, 2, ',', ' ') ?> €</td>
                                <td class="py-2 px-3 text-end"><?= number_format((float) $linha->percentual_iva, 2, ',', ' ') ?>%</td>
                                <td class="py-2 px-3 text-end"><?= number_format((float) $linha->valor_iva, 2, ',', ' ') ?> €</td>
                                <td class="py-2 px-3 text-end fw-bold" style="color: var(--burgundy);"><?= number_format($totalLinha, 2, ',', ' ') ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5 col-lg-4">
                    <div class="p-3 rounded-2" style="background-color: var(--bg-color); border: 1px solid var(--burgundy); color: var(--text-dark);">
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span>Subtotal (Valor Líquido)</span>
                            <span><?= number_format((float) $model->valor_liquido, 2, ',', ' ') ?> €</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small pb-2 mb-2" style="border-bottom: 1px solid rgba(31, 25, 22, 0.12);">
                            <span>IVA</span>
                            <span><?= number_format((float) $model->valor_iva, 2, ',', ' ') ?> €</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="font-serif h5 mb-0">Total</strong>
                            <strong class="h4 fw-bold mb-0" style="color: var(--burgundy);">
                                <?= number_format((float) $model->valor_total, 2, ',', ' ') ?> €
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3 pt-2 text-center small opacity-75" style="border-top: 1px solid rgba(31, 25, 22, 0.1); color: var(--text-dark);">
                Obrigado por escolher a EventLink. Este documento serve como comprovativo da sua fatura.
            </div>
        </div>
    </article>
</div>

<?php
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js', [
    'position' => \yii\web\View::POS_END,
]);
$faturaId = (int) $model->id;
$js = <<<JS
document.getElementById('btn-download-pdf').addEventListener('click', function () {
    const elemento = document.getElementById('fatura-documento');
    const opcoes = {
        margin: [6, 6, 6, 6],
        filename: 'fatura-{$faturaId}.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, scrollY: 0 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opcoes).from(elemento).save();
});
JS;
$this->registerJs($js);
?>
