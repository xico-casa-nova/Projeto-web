<?php

declare(strict_types=1);

use common\models\Evento;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Modal;
use yii\helpers\Html;
use yii\helpers\Json;

$this->title = $local->nome;
$this->params['breadcrumbs'][] = ['label' => 'Espaços', 'url' => ['site/espacos']];
$this->params['breadcrumbs'][] = $this->title;

$datasOcupadas = Evento::find()
    ->select('DATE(data_inicio)')
    ->where(['local_id' => $local->id])
    ->andWhere(['in', 'estado', [Evento::ESTADO_AGENDADO, Evento::ESTADO_EM_EXECUCAO]])
    ->column();

$datasOcupadasJson = Json::encode($datasOcupadas);
$inputDataId = Html::getInputId($reservaModel, 'data_inicio');

$this->registerCssFile('https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/flatpickr', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js', ['position' => \yii\web\View::POS_END]);

$icons = [
    'calendar' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    'users' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'mapPin' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    'catering' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>',
    'garden' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><path d="M12 22v-7"/><path d="M7 15a5 5 0 0 1 10 0Z"/><path d="M8.5 10a3.5 3.5 0 0 1 7 0Z"/><path d="M10 6a2 2 0 0 1 4 0Z"/></svg>',
    'parking' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>',
    'clock' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    'tag' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
    'check' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><polyline points="20 6 9 17 4 12"/></svg>',
    'arrowLeft' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>',
];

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
                                            alt="<?= Html::encode($local->nome) ?> - fotografia 2"
                                            class="w-100 rounded-3"
                                            style="height: 186px; object-fit: cover;">
                                    </div>
                                <?php endif; ?>
                                <?php if (isset($fotosSecundarias[1])): ?>
                                    <div class="col-6">
                                        <img
                                            src="<?= Html::encode($fotosSecundarias[1]) ?>"
                                            alt="<?= Html::encode($local->nome) ?> - fotografia 3"
                                            class="w-100 rounded-3"
                                            style="height: 186px; object-fit: cover;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if (isset($fotosSecundarias[2])): ?>
                                <div class="position-relative">
                                    <img
                                        src="<?= Html::encode($fotosSecundarias[2]) ?>"
                                        alt="<?= Html::encode($local->nome) ?> - fotografia 4"
                                        class="w-100 rounded-3"
                                        style="height: 186px; object-fit: cover;">
                                    <?php if ($totalFotos > 1): ?>
                                        <span class="badge position-absolute bottom-0 end-0 m-2 px-3 py-2" style="background-color: var(--card-bg); color: var(--text-dark); border: 1px solid rgba(31,25,22,0.22);">
                                            <?= $totalFotos ?> fotos
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <section class="p-4 rounded-3 mb-4" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.12);">
                <h2 class="h4 font-serif fw-bold mb-3" style="color: var(--text-dark);">Sobre o espaço</h2>
                <p class="mb-0" style="color: var(--text-dark); line-height: 1.75; font-size: 1rem;">
                    <?= nl2br(Html::encode($local->descricao ?: 'Espaço exclusivo disponível para reserva através da EventLink.')) ?>
                </p>
            </section>

            <section class="p-4 rounded-3" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.12);">
                <h2 class="h4 font-serif fw-bold mb-4" style="color: var(--text-dark);">Dados de interesse</h2>
                <div class="row g-3" style="color: var(--text-dark); font-size: 0.95rem;">
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <span style="color: var(--burgundy);"><?= $icons['calendar'] ?></span>
                        <span>Só realiza 1 evento por dia</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <span style="color: var(--burgundy);"><?= $icons['users'] ?></span>
                        <span>Capacidade até <?= Html::encode((string)$local->capacidade_total) ?> convidados</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <span style="color: var(--burgundy);"><?= $icons['mapPin'] ?></span>
                        <span><?= Html::encode($local->cidade) ?><?= $local->codigo_postal ? ' (' . Html::encode($local->codigo_postal) . ')' : '' ?></span>
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <span style="color: var(--burgundy);"><?= $icons['catering'] ?></span>
                        <span>Espaço preparado para catering</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <span style="color: var(--burgundy);"><?= $icons['garden'] ?></span>
                        <span>Zona exterior / jardim</span>
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <span style="color: var(--burgundy);"><?= $icons['parking'] ?></span>
                        <span>Estacionamento disponível</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <aside class="card border-0 shadow-sm sticky-lg-top" style="top: 90px; background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.12) !important; border-radius: 12px;" aria-label="Resumo do espaço e reserva">
                <div class="card-body p-4">
                    <span class="badge d-inline-flex align-items-center gap-1 mb-2 px-3 py-2" style="background-color: var(--bg-color); color: var(--burgundy); font-weight: 700;">
                        <?= $icons['check'] ?>
                        <span>Espaço Verificado EventLink</span>
                    </span>

                    <h1 class="h3 font-serif fw-bold mb-2" style="color: var(--text-dark);">
                        <?= Html::encode($local->nome) ?>
                    </h1>

                    <p class="d-flex align-items-center gap-2 small mb-4" style="color: var(--text-dark);">
                        <span style="color: var(--burgundy);"><?= $icons['mapPin'] ?></span>
                        <span><?= Html::encode($local->morada) ?>, <?= Html::encode($local->cidade) ?></span>
                    </p>

                    <div class="rounded-3 p-3 mb-4" style="background-color: var(--bg-color); border: 1px solid rgba(31, 25, 22, 0.14);">
                        <div class="d-flex align-items-center gap-2 pb-2 mb-2" style="border-bottom: 1px solid rgba(31, 25, 22, 0.14); color: var(--text-dark);">
                            <span style="color: var(--burgundy);"><?= $icons['tag'] ?></span>
                            <strong style="color: var(--burgundy);">Aluguer a partir de:</strong>
                            <span class="fw-semibold"><?= Yii::$app->formatter->asCurrency($local->preco_aluguer_base, 'EUR') ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2" style="color: var(--text-dark);">
                            <span style="color: var(--burgundy);"><?= $icons['users'] ?></span>
                            <strong style="color: var(--burgundy);">Convidados:</strong>
                            <span class="fw-semibold">Até <?= Html::encode((string)$local->capacidade_total) ?> pessoas</span>
                        </div>
                    </div>

                    <p class="d-flex align-items-center justify-content-center gap-2 small fw-semibold mb-3" style="color: var(--text-dark);">
                        <span style="color: var(--burgundy);"><?= $icons['clock'] ?></span>
                        <span>Resposta em 24 horas</span>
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
                            $icons['arrowLeft'] . '<span>Voltar aos espaços</span>',
                            ['site/espacos'],
                            ['class' => 'btn btn-outline-burgundy w-100 justify-content-center gap-2']
                        ) ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<?php if (!Yii::$app->user->isGuest): ?>
    <?php Modal::begin([
        'id' => 'modalReserva',
        'title' => '<span class="d-block small text-uppercase fw-bold" style="color: var(--burgundy); letter-spacing: 0.05em;">' . Html::encode($local->nome) . '</span>'
            . '<span class="h4 font-serif fw-bold mb-0 d-block" style="color: var(--text-dark);">Pedir orçamento / Reservar</span>',
        'size' => Modal::SIZE_LARGE,
        'centerVertical' => true,
        'scrollable' => true,
        'options' => ['aria-label' => 'Formulário de pedido de reserva'],
        'headerOptions' => ['class' => 'modal-header border-0 pb-1 px-4 pt-4', 'style' => 'background-color: var(--card-bg);'],
        'bodyOptions' => ['class' => 'modal-body pt-2 px-4 pb-4', 'style' => 'background-color: var(--card-bg);'],
        'closeButton' => ['aria-label' => 'Fechar janela', 'style' => 'min-width: 44px; min-height: 44px;'],
    ]); ?>
        <p class="mb-3" style="color: var(--text-dark); font-size: 0.95rem;">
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
                    'class' => 'form-control',
                    'style' => 'min-height: 44px; color: var(--text-dark);',
                    'placeholder' => 'Ex.: Casamento, Festa de Aniversário, Evento Corporativo...',
                ])->label('Título do Evento', ['class' => 'form-label fw-semibold', 'style' => 'color: var(--text-dark);']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($reservaModel, 'tipo_evento_id')->dropDownList($tiposEvento, [
                    'prompt' => 'Selecione...',
                    'class' => 'form-select',
                    'style' => 'min-height: 44px; color: var(--text-dark);',
                ])->label('Tipo de Evento', ['class' => 'form-label fw-semibold', 'style' => 'color: var(--text-dark);']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($reservaModel, 'data_inicio')->textInput([
                    'class' => 'form-control',
                    'placeholder' => 'Escolha o dia...',
                    'autocomplete' => 'off',
                    'style' => 'min-height: 44px; color: var(--text-dark); background-color: #fff;',
                ])->label('Dia do Evento', ['class' => 'form-label fw-semibold', 'style' => 'color: var(--text-dark);']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($reservaModel, 'num_estimado_pessoas')->input('number', [
                    'min' => 1,
                    'max' => $local->capacidade_total ?: null,
                    'class' => 'form-control',
                    'style' => 'min-height: 44px; color: var(--text-dark);',
                    'placeholder' => 'Ex.: 100',
                ])->label('Nº aprox. de convidados', ['class' => 'form-label fw-semibold', 'style' => 'color: var(--text-dark);']) ?>
            </div>

            <?php if (!empty($servicosExtra)): ?>
                <div class="col-12">
                    <fieldset>
                        <legend class="form-label fw-semibold mb-2" style="color: var(--text-dark); font-size: 0.95rem;">
                            Serviços extra (opcional)
                        </legend>
                        <div class="row g-2">
                            <?php foreach ($servicosExtra as $servico): ?>
                                <div class="col-md-6">
                                    <label class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 rounded-2 w-100" style="background-color: var(--bg-color); border: 1px solid rgba(31, 25, 22, 0.22); cursor: pointer; min-height: 48px; color: var(--text-dark);">
                                        <span class="d-flex align-items-center gap-2">
                                            <input
                                                type="checkbox"
                                                name="servicos_extra[]"
                                                value="<?= (int) $servico->id ?>"
                                                data-preco="<?= (float) $servico->preco ?>"
                                                data-cobranca="<?= Html::encode($servico->tipo_cobranca) ?>"
                                                class="form-check-input mt-0 js-servico-extra"
                                                style="width: 1.2rem; height: 1.2rem; border-color: var(--burgundy);">
                                            <span class="small fw-semibold">
                                                <?= Html::encode($servico->nome) ?>
                                                <?php if ($servico->tipo_cobranca === \common\models\Produto::TIPO_COBRANCA_POR_PESSOA): ?>
                                                    <span class="fw-normal">/pessoa</span>
                                                <?php endif; ?>
                                            </span>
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
                    'class' => 'form-control',
                    'style' => 'color: var(--text-dark);',
                    'placeholder' => 'Olá! Gostaria de saber mais detalhes e reservar este espaço...',
                ])->label('Mensagem / Notas adicionais', ['class' => 'form-label fw-semibold', 'style' => 'color: var(--text-dark);']) ?>
            </div>

            <div class="col-12">
                <div
                    id="estimativa-box"
                    class="p-3 rounded-3"
                    aria-live="polite"
                    data-url="<?= Html::encode(\yii\helpers\Url::to(['/reserva/calcular-orcamento'])) ?>"
                    data-local-id="<?= (int) $local->id ?>"
                    style="background-color: var(--bg-color); border: 2px solid var(--burgundy); color: var(--text-dark);">
                    <div class="fw-bold mb-2" style="color: var(--burgundy);">Estimativa de Preço</div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Aluguer base do espaço</span>
                        <span id="est-espaco"><?= Yii::$app->formatter->asCurrency($local->preco_aluguer_base, 'EUR') ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Preço dos Convidados (<span id="est-preco-pessoa">0,00&nbsp;&euro;</span>/pessoa)</span>
                        <span id="est-total-pessoas">0,00&nbsp;&euro;</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Serviços extra selecionados</span>
                        <span id="est-servicos">0,00&nbsp;&euro;</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Taxa de organização</span>
                        <span id="est-org">100,00&nbsp;&euro;</span>
                    </div>
                    <div class="d-flex justify-content-between small pb-2 mb-2" style="border-bottom: 1px solid rgba(31, 25, 22, 0.18);">
                        <span>Taxa de plataforma (5%)</span>
                        <span id="est-plat">0,00&nbsp;&euro;</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline fw-bold fs-5">
                        <span>Total estimado</span>
                        <span id="est-total" style="color: var(--burgundy);">0,00&nbsp;&euro;</span>
                    </div>
                </div>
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
    <?php
    $csrfParam = Yii::$app->request->csrfParam;
    $csrfToken = Yii::$app->request->csrfToken;
    $js = <<<JS
(function () {
    flatpickr('#{$inputDataId}', {
        locale: 'pt',
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        minDate: 'today',
        disable: {$datasOcupadasJson}
    });

    const box = document.getElementById('estimativa-box');
    if (!box) return;

    const url = box.dataset.url;
    const localId = box.dataset.localId;
    const selectTipoEvento = document.getElementById('evento-tipo_evento_id');
    const inputPessoas = document.getElementById('evento-num_estimado_pessoas');
    const checkboxes = document.querySelectorAll('.js-servico-extra');
    const fmt = new Intl.NumberFormat('pt-PT', { style: 'currency', currency: 'EUR' });

    function atualizar() {
        const body = new FormData();
        body.append('{$csrfParam}', '{$csrfToken}');
        body.append('local_id', localId);
        body.append('tipo_evento_id', selectTipoEvento ? (selectTipoEvento.value || '0') : '0');
        body.append('num_estimado_pessoas', inputPessoas ? (inputPessoas.value || '0') : '0');

        checkboxes.forEach(function (cb) {
            if (cb.checked) {
                body.append('servicos_extra[]', cb.value);
            }
        });

        fetch(url, {
            method: 'POST',
            body: body,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                document.getElementById('est-espaco').textContent = fmt.format(data.preco_espaco || 0);
                document.getElementById('est-preco-pessoa').textContent = fmt.format(data.preco_base_pessoa || 0);
                document.getElementById('est-total-pessoas').textContent = fmt.format(data.total_pessoas || 0);
                document.getElementById('est-servicos').textContent = fmt.format(data.total_servicos || 0);
                document.getElementById('est-org').textContent = fmt.format(data.taxa_organizacao || 0);
                document.getElementById('est-plat').textContent = fmt.format(data.taxa_plataforma || 0);
                document.getElementById('est-total').textContent = fmt.format(data.total || 0);
            });
    }

    if (selectTipoEvento) selectTipoEvento.addEventListener('change', atualizar);
    if (inputPessoas) inputPessoas.addEventListener('input', atualizar);
    checkboxes.forEach(function (cb) { cb.addEventListener('change', atualizar); });
    atualizar();
})();
JS;
    $this->registerJs($js, \yii\web\View::POS_READY);
    ?>
<?php endif; ?>
