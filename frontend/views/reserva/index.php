<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Evento[] $reservas */

use yii\helpers\Html;

$this->title = 'As Minhas Reservas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reserva-index py-5 mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="font-serif h2 fw-bold mb-0" style="color: var(--burgundy);">
            <?= Html::encode($this->title) ?>
        </h1>
        <?= Html::a('Explorar Espaços', ['/site/espacos'], [
            'class' => 'btn btn-burgundy',
            'style' => 'min-height: 44px; display: inline-flex; align-items: center; font-size: 0.95rem;',
        ]) ?>
    </div>

    <?php if (empty($reservas)): ?>
        <div class="card border-0 shadow-sm p-5 text-center" style="background-color: var(--card-bg);">
            <p class="mb-3" style="color: var(--text-dark);">Ainda não efetuou nenhuma reserva.</p>
            <div>
                <?= Html::a('Explorar espaços e reservar', ['/site/espacos'], ['class' => 'btn btn-burgundy']) ?>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($reservas as $reserva): ?>
                <?php
                $local = $reserva->local;
                $fotoCapa = $local?->foto_capa_url ?: ($local?->localFotos[0]->foto_url ?? null);
                $estimativa = $reserva->calcularEstimativa();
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
                                <span class="badge text-uppercase px-2 py-1" style="background-color: var(--burgundy); color: #ffffff;">
                                    <?= Html::encode($reserva->estado) ?>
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

                            <?php if (!empty($reserva->eventoProdutos)): ?>
                                <div class="p-3 rounded-2 small mb-3" style="background-color: var(--bg-color); color: var(--text-dark);">
                                    <strong class="d-block mb-1" style="color: var(--burgundy);">Serviços Extra:</strong>
                                    <ul class="list-unstyled mb-0">
                                        <?php foreach ($reserva->eventoProdutos as $ep): ?>
                                            <li class="d-flex justify-content-between gap-2">
                                                <span><?= Html::encode($ep->produto->nome ?? 'Serviço') ?></span>
                                                <strong style="color: var(--burgundy);"><?= $ep->produto ? Yii::$app->formatter->asCurrency($ep->produto->preco, 'EUR') : '' ?></strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($reserva->descricao)): ?>
                                <div class="p-3 rounded-2 small mb-3" style="background-color: var(--bg-color); color: var(--text-dark);">
                                    <strong class="d-block mb-1" style="color: var(--burgundy);">Notas:</strong>
                                    <?= nl2br(Html::encode($reserva->descricao)) ?>
                                </div>
                            <?php endif; ?>

                            <div class="p-3 rounded-2 small mb-3 d-flex justify-content-between align-items-center" style="background-color: var(--bg-color); border: 1px solid var(--burgundy); color: var(--text-dark);">
                                <strong>Total Estimado:</strong>
                                <span class="fs-6 fw-bold" style="color: var(--burgundy);">
                                    <?= Yii::$app->formatter->asCurrency($estimativa['total'], 'EUR') ?>
                                </span>
                            </div>

                            <?php if (!empty($reserva->criado_em)): ?>
                                <p class="small mb-0 mt-auto pt-2" style="border-top: 1px solid rgba(31, 25, 22, 0.1); color: var(--text-dark);">
                                    <strong>Pedido efetuado em:</strong> <?= Html::encode(date('d/m/Y H:i', strtotime($reserva->criado_em))) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
