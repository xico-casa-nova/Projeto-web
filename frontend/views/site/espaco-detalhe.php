<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Local $local */
/** @var common\models\Evento $reservaModel */
/** @var array<int, string> $tiposEvento */
/** @var common\models\Produto[] $servicosExtra */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Modal;
use yii\helpers\Html;

$this->title = $local->nome;
$this->params['breadcrumbs'][] = ['label' => 'Espaços', 'url' => ['site/espacos']];
$this->params['breadcrumbs'][] = $this->title;

$fotos = [];
if (!empty($local->foto_capa_url)) {
    $fotos[] = $local->foto_capa_url;
}
foreach ($local->localFotos as $foto) {
    if (!empty($foto->foto_url) && !in_array($foto->foto_url, $fotos, true)) {
        $fotos[] = $foto->foto_url;
    }
}
$totalFotos = count($fotos);
$fotoPrincipal = $fotos[0] ?? null;
$fotosSecundarias = array_slice($fotos, 1, 3);
?>
<div class="site-espaco-detalhe py-5 mt-4">
    <div class="row g-4 align-items-start">
        <!-- Coluna Esquerda: Galeria + Informação -->
        <div class="col-lg-8">
            <?php if ($fotoPrincipal !== null): ?>
                <div class="row g-2 mb-4">
                    <div class="<?= empty($fotosSecundarias) ? 'col-12' : 'col-md-7' ?>">
                        <img
                            src="<?= Html::encode($fotoPrincipal) ?>"
                            alt="<?= Html::encode($local->nome) ?>"
                            class="w-100 rounded-3 shadow-sm"
                            style="height: 380px; object-fit: cover;">
                    </div>
                    <?php if (!empty($fotosSecundarias)): ?>
                        <div class="col-md-5 d-flex flex-column gap-2">
                            <div class="row g-2">
                                <?php if (isset($fotosSecundarias[0])): ?>
                                    <div class="<?= isset($fotosSecundarias[1]) ? 'col-6' : 'col-12' ?>">
                                        <img
                                            src="<?= Html::encode($fotosSecundarias[0]) ?>"
                                            alt="<?= Html::encode($local->nome) ?> - foto 2"
                                            class="w-100 rounded-3"
                                            style="height: 186px; object-fit: cover;">
                                    </div>
                                <?php endif; ?>
                                <?php if (isset($fotosSecundarias[1])): ?>
                                    <div class="col-6">
                                        <img
                                            src="<?= Html::encode($fotosSecundarias[1]) ?>"
                                            alt="<?= Html::encode($local->nome) ?> - foto 3"
                                            class="w-100 rounded-3"
                                            style="height: 186px; object-fit: cover;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if (isset($fotosSecundarias[2])): ?>
                                <div class="position-relative">
                                    <img
                                        src="<?= Html::encode($fotosSecundarias[2]) ?>"
                                        alt="<?= Html::encode($local->nome) ?> - foto 4"
                                        class="w-100 rounded-3"
                                        style="height: 186px; object-fit: cover;">
                                    <?php if ($totalFotos > 1): ?>
                                        <span class="badge position-absolute bottom-0 end-0 m-2 px-3 py-2" style="background-color: var(--card-bg); color: var(--text-dark); border: 1px solid rgba(31,25,22,0.18);">
                                            <?= $totalFotos ?> fotos
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Sobre o espaço -->
            <section class="p-4 rounded-3 mb-4" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.08);">
                <h2 class="h4 font-serif fw-bold mb-3" style="color: var(--text-dark);">Sobre o espaço</h2>
                <p class="mb-0" style="color: var(--text-dark); line-height: 1.7;">
                    <?= nl2br(Html::encode($local->descricao ?: 'Espaço exclusivo disponível para reserva através da EventLink.')) ?>
                </p>
            </section>

            <!-- Dados de interesse -->
            <section class="p-4 rounded-3" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.08);">
                <h2 class="h4 font-serif fw-bold mb-4" style="color: var(--text-dark);">Dados de interesse</h2>
                <div class="row g-3" style="color: var(--text-dark);">
                    <div class="col-md-4 d-flex align-items-start gap-2">
                        <span style="color: var(--burgundy);" aria-hidden="true">&#128197;</span>
                        <span>Só realiza 1 evento por dia</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-start gap-2">
                        <span style="color: var(--burgundy);" aria-hidden="true">&#128101;</span>
                        <span>Capacidade até <?= Html::encode((string)$local->capacidade_total) ?> convidados</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-start gap-2">
                        <span style="color: var(--burgundy);" aria-hidden="true">&#128205;</span>
                        <span><?= Html::encode($local->cidade) ?><?= $local->codigo_postal ? ' (' . Html::encode($local->codigo_postal) . ')' : '' ?></span>
                    </div>
                    <div class="col-md-4 d-flex align-items-start gap-2">
                        <span style="color: var(--burgundy);" aria-hidden="true">&#127869;</span>
                        <span>Espaço preparado para catering</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-start gap-2">
                        <span style="color: var(--burgundy);" aria-hidden="true">&#127795;</span>
                        <span>Zona exterior / jardim</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-start gap-2">
                        <span style="color: var(--burgundy);" aria-hidden="true">&#128663;</span>
                        <span>Estacionamento disponível</span>
                    </div>
                </div>
            </section>
        </div>

        <!-- Coluna Direita: Resumo + Pedir Orçamento (Reserva) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-lg-top" style="top: 90px; background-color: var(--card-bg); border-radius: 12px;">
                <div class="card-body p-4">
                    <span class="badge mb-2 px-3 py-2" style="background-color: var(--bg-color); color: var(--burgundy); font-weight: 600;">
                        Espaço Verificado EventLink
                    </span>

                    <h1 class="h3 font-serif fw-bold mb-2" style="color: var(--text-dark);">
                        <?= Html::encode($local->nome) ?>
                    </h1>

                    <p class="small mb-4" style="color: var(--text-dark);">
                        &#128205; <?= Html::encode($local->morada) ?>, <?= Html::encode($local->cidade) ?>
                    </p>

                    <div class="rounded-3 p-3 mb-4" style="background-color: var(--bg-color); border: 1px solid rgba(31, 25, 22, 0.1);">
                        <div class="d-flex align-items-center gap-2 pb-2 mb-2" style="border-bottom: 1px solid rgba(31, 25, 22, 0.1); color: var(--text-dark);">
                            <strong style="color: var(--burgundy);">Aluguer a partir de:</strong>
                            <span><?= Yii::$app->formatter->asCurrency($local->preco_aluguer_base, 'EUR') ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2" style="color: var(--text-dark);">
                            <strong style="color: var(--burgundy);">Convidados:</strong>
                            <span>Até <?= Html::encode((string)$local->capacidade_total) ?> pessoas</span>
                        </div>
                    </div>

                    <p class="small text-center mb-3" style="color: var(--text-dark);">
                        &#9889; Resposta em 24 horas
                    </p>

                    <div class="d-grid gap-2">
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a(
                                'Pedir orçamento',
                                ['/reserva/create', 'local_id' => $local->id],
                                [
                                    'class' => 'btn btn-burgundy btn-lg w-100',
                                    'style' => 'min-height: 48px; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;',
                                ]
                            ) ?>
                        <?php else: ?>
                            <?= Html::button(
                                'Pedir orçamento',
                                [
                                    'type' => 'button',
                                    'class' => 'btn btn-burgundy btn-lg w-100',
                                    'style' => 'min-height: 48px; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;',
                                    'data-bs-toggle' => 'modal',
                                    'data-bs-target' => '#modalReserva',
                                ]
                            ) ?>
                        <?php endif; ?>
                        <?= Html::a(
                            '&larr; Voltar aos espaços',
                            ['site/espacos'],
                            ['class' => 'btn btn-outline-burgundy w-100']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!Yii::$app->user->isGuest): ?>
    <?php Modal::begin([
        'id' => 'modalReserva',
        'title' => '<span class="d-block small text-uppercase fw-semibold" style="color: var(--burgundy); letter-spacing: 0.05em;">' . Html::encode($local->nome) . '</span>'
            . '<span class="h4 font-serif fw-bold mb-0 d-block" style="color: var(--text-dark);">Pedir orçamento / Reservar</span>',
        'size' => Modal::SIZE_LARGE,
        'centerVertical' => true,
        'scrollable' => true,
        'options' => ['aria-label' => 'Formulário de pedido de reserva'],
        'headerOptions' => ['class' => 'modal-header border-0 pb-1', 'style' => 'background-color: var(--card-bg);'],
        'bodyOptions' => ['class' => 'modal-body pt-2 px-4 pb-4', 'style' => 'background-color: var(--card-bg);'],
        'closeButton' => ['aria-label' => 'Fechar janela'],
    ]); ?>
        <p class="small mb-3" style="color: var(--text-dark);">
            Preencha este formulário para submeter o seu pedido de reserva. A nossa equipa entrará em contacto consigo em breve.
        </p>

        <?php $form = ActiveForm::begin([
            'id' => 'modal-reserva-form',
            'action' => ['/reserva/create', 'local_id' => $local->id],
            'method' => 'post',
        ]); ?>

        <?= $form->field($reservaModel, 'local_id')->hiddenInput()->label(false) ?>

        <div class="row g-3">
            <div class="col-12">
                <?= $form->field($reservaModel, 'titulo')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Ex.: Casamento, Festa de Aniversário, Evento Corporativo...',
                ])->label('Título do Evento') ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($reservaModel, 'tipo_evento_id')->dropDownList($tiposEvento, [
                    'prompt' => 'Selecione...',
                ])->label('Tipo de Evento') ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($reservaModel, 'data_inicio')->input('date', [
                    'min' => date('Y-m-d'),
                ])->label('Dia do Evento') ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($reservaModel, 'num_estimado_pessoas')->input('number', [
                    'min' => 1,
                    'max' => $local->capacidade_total ?: null,
                    'placeholder' => 'Ex.: 100',
                ])->label('Nº aprox. de convidados') ?>
            </div>

            <?php if (!empty($servicosExtra)): ?>
                <div class="col-12">
                    <fieldset>
                        <legend class="form-label fw-semibold small mb-2" style="color: var(--text-dark);">
                            Serviços extra (opcional)
                        </legend>
                        <div class="row g-2">
                            <?php foreach ($servicosExtra as $servico): ?>
                                <div class="col-md-6">
                                    <label class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-2 w-100" style="background-color: var(--bg-color); border: 1px solid rgba(31, 25, 22, 0.14); cursor: pointer; min-height: 44px; color: var(--text-dark);">
                                        <span class="d-flex align-items-center gap-2">
                                            <input
                                                type="checkbox"
                                                name="servicos_extra[]"
                                                value="<?= (int) $servico->id ?>"
                                                class="form-check-input mt-0">
                                            <span class="small fw-semibold"><?= Html::encode($servico->nome) ?></span>
                                        </span>
                                        <span class="small fw-bold" style="color: var(--burgundy); white-space: nowrap;">
                                            <?= Yii::$app->formatter->asCurrency($servico->preco, 'EUR') ?>
                                        </span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                </div>
            <?php endif; ?>

            <div class="col-12">
                <?= $form->field($reservaModel, 'descricao')->textarea([
                    'rows' => 3,
                    'placeholder' => 'Olá! Gostaria de saber mais detalhes e reservar este espaço...',
                ])->label('Mensagem / Notas adicionais') ?>
            </div>
        </div>

        <div class="d-grid mt-4">
            <?= Html::submitButton('Enviar pedido de reserva', [
                'class' => 'btn btn-burgundy btn-lg w-100',
                'style' => 'min-height: 48px; font-size: 1rem;',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    <?php Modal::end(); ?>
<?php endif; ?>
