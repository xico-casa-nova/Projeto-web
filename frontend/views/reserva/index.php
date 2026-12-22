<?php

declare(strict_types=1);

use common\models\Evento;
use common\models\Fatura;
use yii\bootstrap5\Modal;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'As Minhas Reservas';
$this->params['breadcrumbs'][] = $this->title;
$estadoAtual = $estadoAtual ?? null;
?>
<div class="reserva-index py-5 mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <h1 class="font-serif h2 fw-bold mb-0" style="color: var(--burgundy); line-height: 1;">
            <?= Html::encode($this->title) ?>
        </h1>
        <?= Html::a('Explorar Espaços', ['/site/espacos'], [
            'class' => 'btn btn-burgundy',
            'style' => 'min-height: 44px; display: inline-flex; align-items: center; font-size: 0.95rem;',
        ]) ?>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <?= Html::a('Todos', ['index'], [
            'class' => 'btn btn-sm d-inline-flex align-items-center justify-content-center ' . ($estadoAtual === null ? 'btn-burgundy' : 'btn-outline-burgundy'),
            'style' => 'min-height: 36px; border-radius: 999px; padding: 0 16px; font-weight: 600;',
        ]) ?>
        <?php foreach (Evento::optsEstado() as $valor => $label): ?>
            <?php if ($valor === Evento::ESTADO_EM_EXECUCAO) continue; ?>
            <?= Html::a(Html::encode($label), ['index', 'estado' => $valor], [
                'class' => 'btn btn-sm d-inline-flex align-items-center justify-content-center ' . ($estadoAtual === $valor ? 'btn-burgundy' : 'btn-outline-burgundy'),
                'style' => 'min-height: 36px; border-radius: 999px; padding: 0 16px; font-weight: 600;',
            ]) ?>
        <?php endforeach; ?>
    </div>

    <?php if (empty($reservas)): ?>
        <div class="card border-0 shadow-sm p-5 text-center" style="background-color: var(--card-bg);">
            <p class="mb-3" style="color: var(--text-dark);">
                <?= $estadoAtual !== null
                    ? 'Não existem reservas com o estado selecionado.'
                    : 'Ainda não efetuou nenhuma reserva.' ?>
            </p>
            <div>
                <?= $estadoAtual !== null
                    ? Html::a('Ver todas as reservas', ['index'], ['class' => 'btn btn-burgundy'])
                    : Html::a('Explorar espaços e reservar', ['/site/espacos'], ['class' => 'btn btn-burgundy']) ?>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($reservas as $reserva): ?>
                <?php
                $local = $reserva->local;
                $fotoCapa = $local?->foto_capa_url ?: ($local?->localFotos[0]->foto_url ?? null);
                $estimativa = $reserva->calcularEstimativa();
                $faturaAtiva = null;
                foreach ($reserva->faturas as $fatura) {
                    if ($fatura->estado !== Fatura::ESTADO_ANULADA) {
                        $faturaAtiva = $fatura;
                        break;
                    }
                }
                $badgeStyle = match ($reserva->estado) {
                    Evento::ESTADO_RASCUNHO => 'background-color: #b45309; color: #ffffff;',
                    Evento::ESTADO_AGENDADO => 'background-color: #2d6a4f; color: #ffffff;',
                    Evento::ESTADO_CONCLUIDO => 'background-color: #4b5563; color: #ffffff;',
                    Evento::ESTADO_CANCELADO => 'background-color: #7a2222; color: #ffffff;',
                    Evento::ESTADO_RECUSADO => 'background-color: #991b1b; color: #ffffff;',
                    default => 'background-color: var(--burgundy); color: #ffffff;',
                };
                ?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm overflow-hidden" style="background-color: var(--card-bg); border-radius: 12px;">
                        <?php if ($fotoCapa): ?>
                            <img
                                src="<?= Html::encode($fotoCapa) ?>"
                                alt="<?= Html::encode($local->nome ?? $reserva->titulo) ?>"
                                class="w-100"
                                style="height: 200px; object-fit: cover;">
                        <?php endif; ?>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-uppercase px-2 py-1" style="<?= $badgeStyle ?>">
                                    <?= Html::encode($reserva->displayEstado()) ?>
                                </span>

                                <small class="fw-semibold" style="color: var(--text-dark);">
                                    <?= (int) $reserva->num_estimado_pessoas ?> convidados
                                </small>
                            </div>

                            <h2 class="h5 font-serif fw-bold mb-2" style="color: var(--text-dark);">
                                <?= Html::encode($reserva->titulo) ?>
                            </h2>

                            <ul class="list-unstyled small mb-3" style="color: var(--text-dark); line-height: 1.7;">
                                <?php if ($local !== null): ?>
                                    <li>
                                        <strong>Espaço:</strong>
                                        <?= Html::a(Html::encode($local->nome), ['/site/espaco-detalhe', 'id' => $local->id], ['class' => 'link-burgundy']) ?>
                                    </li>
                                    <li><strong>Localização:</strong> <?= Html::encode($local->cidade) ?></li>
                                <?php endif; ?>
                                <li><strong>Tipo de Evento:</strong> <?= Html::encode($reserva->tipoEvento->nome ?? '—') ?></li>
                                <li><strong>Dia do Evento:</strong> <?= Html::encode(date('d/m/Y', strtotime($reserva->data_inicio))) ?></li>
                                <?php if ($local !== null): ?>
                                    <li><strong>Preço Base do Espaço:</strong> <?= Yii::$app->formatter->asCurrency($local->preco_aluguer_base, 'EUR') ?></li>
                                <?php endif; ?>
                            </ul>

                            <?php if (!empty($reserva->descricao)): ?>
                                <div class="p-3 rounded-2 small mb-3" style="background-color: var(--bg-color); color: var(--text-dark);">
                                    <strong class="d-block mb-1" style="color: var(--burgundy);">Notas:</strong>
                                    <?= nl2br(Html::encode($reserva->descricao)) ?>
                                </div>
                            <?php endif; ?>

                            <div class="p-3 rounded-2 small mb-3" style="background-color: var(--bg-color); color: var(--text-dark);">
                                <strong class="d-block mb-1" style="color: var(--burgundy);">Serviços Extra:</strong>
                                <?php if (!empty($reserva->eventoProdutos)): ?>
                                    <ul class="list-unstyled mb-0">
                                        <?php foreach ($reserva->eventoProdutos as $ep): ?>
                                            <li class="d-flex justify-content-between gap-2">
                                                <span><?= Html::encode($ep->produto->nome ?? 'Serviço') ?></span>
                                                <strong style="color: var(--burgundy);"><?= $ep->produto ? Yii::$app->formatter->asCurrency($ep->produto->preco, 'EUR') : '' ?></strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <span class="text-muted">Nenhum serviço extra selecionado.</span>
                                <?php endif; ?>
                            </div>

                            <div class="p-3 rounded-2 small mb-3 d-flex justify-content-between align-items-center" style="background-color: var(--bg-color); border: 1px solid var(--burgundy); color: var(--text-dark);">
                                <strong>Total Estimado:</strong>
                                <span class="fs-6 fw-bold" style="color: var(--burgundy);">
                                    <?= Yii::$app->formatter->asCurrency($estimativa['total'], 'EUR') ?>
                                </span>
                            </div>

                            <?php if (!empty($reserva->criado_em)): ?>
                                <p class="small mb-3 mt-auto pt-2" style="border-top: 1px solid rgba(31, 25, 22, 0.1); color: var(--text-dark);">
                                    <strong>Pedido efetuado em:</strong> <?= Html::encode(date('d/m/Y H:i', strtotime($reserva->criado_em))) ?>
                                </p>
                            <?php endif; ?>

                            <div class="d-grid gap-2 pt-3" style="border-top: 1px solid rgba(31, 25, 22, 0.1);">
                                <?= Html::a('Ver detalhes', ['view', 'id' => $reserva->id], [
                                    'class' => 'btn btn-outline-burgundy btn-sm w-100 d-inline-flex align-items-center justify-content-center',
                                    'style' => 'min-height: 38px; border-radius: 8px; font-weight: 600;',
                                ]) ?>
                                <?php if ($faturaAtiva !== null): ?>
                                    <?= Html::a('Ver Fatura', ['/fatura/view', 'id' => $faturaAtiva->id], [
                                        'class' => 'btn btn-burgundy btn-sm w-100 d-inline-flex align-items-center justify-content-center',
                                        'style' => 'min-height: 38px; border-radius: 8px; font-weight: 600;',
                                    ]) ?>
                                <?php endif; ?>
                                <?php if ($reserva->estado === Evento::ESTADO_RASCUNHO): ?>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('Editar', ['update', 'id' => $reserva->id], [
                                            'class' => 'btn btn-burgundy btn-sm flex-fill d-inline-flex align-items-center justify-content-center',
                                            'style' => 'min-height: 38px; border-radius: 8px; font-weight: 600;',
                                        ]) ?>
                                        <?= Html::button('Cancelar', [
                                            'type' => 'button',
                                            'class' => 'btn btn-cancelar-suave btn-sm flex-fill d-inline-flex align-items-center justify-content-center js-btn-cancelar',
                                            'style' => 'min-height: 38px; border-radius: 8px; font-weight: 600;',
                                            'data-bs-toggle' => 'modal',
                                            'data-bs-target' => '#modalCancelarReserva',
                                            'data-url' => Url::to(['cancel', 'id' => $reserva->id]),
                                            'data-titulo' => $reserva->titulo,
                                        ]) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php Modal::begin([
    'id' => 'modalCancelarReserva',
    'title' => '<span class="h5 font-serif fw-bold mb-0" style="color: var(--burgundy);">Cancelar pedido de reserva</span>',
    'centerVertical' => true,
    'headerOptions' => ['class' => 'modal-header border-0 pb-1 px-4 pt-4', 'style' => 'background-color: var(--card-bg);'],
    'bodyOptions' => ['class' => 'modal-body px-4 pb-4', 'style' => 'background-color: var(--card-bg);'],
    'closeButton' => ['aria-label' => 'Fechar janela'],
]); ?>
    <p class="mb-4" style="color: var(--text-dark); line-height: 1.6;">
        Tem a certeza que pretende cancelar o pedido de reserva <strong id="modal-cancelar-titulo"></strong>?
    </p>
    <form id="form-cancelar-reserva" method="post" action="">
        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-cancelar-suave" style="min-height: 40px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">
                Voltar
            </button>
            <button type="submit" class="btn btn-burgundy" style="min-height: 40px; border-radius: 8px; font-weight: 600;">
                Sim, cancelar reserva
            </button>
        </div>
    </form>
<?php Modal::end(); ?>

<?php
$js = <<<JS
document.querySelectorAll('.js-btn-cancelar').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('modal-cancelar-titulo').textContent = btn.dataset.titulo || '';
        document.getElementById('form-cancelar-reserva').action = btn.dataset.url || '';
    });
});
JS;
$this->registerJs($js);
?>
