<?php

declare(strict_types=1);

use common\models\Evento;
use yii\helpers\Html;

$this->title = $model->titulo;
$this->params['breadcrumbs'][] = ['label' => 'As Minhas Reservas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$local = $model->local;
$estimativa = $model->calcularEstimativa();
$badgeStyle = match ($model->estado) {
    Evento::ESTADO_RASCUNHO => 'background-color: #b45309; color: #ffffff;',
    Evento::ESTADO_AGENDADO => 'background-color: #2d6a4f; color: #ffffff;',
    Evento::ESTADO_CONCLUIDO => 'background-color: #4b5563; color: #ffffff;',
    Evento::ESTADO_CANCELADO => 'background-color: #7a2222; color: #ffffff;',
    Evento::ESTADO_RECUSADO => 'background-color: #991b1b; color: #ffffff;',
    default => 'background-color: var(--burgundy); color: #ffffff;',
};
?>
<div class="reserva-view py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="background-color: var(--card-bg); border-radius: 12px;">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <span class="badge text-uppercase px-2 py-1 mb-2" style="<?= $badgeStyle ?>">
                                <?= Html::encode($model->displayEstado()) ?>
                            </span>
                            <h1 class="font-serif h2 fw-bold mb-0" style="color: var(--burgundy);">
                                <?= Html::encode($model->titulo) ?>
                            </h1>
                        </div>
                        <?= Html::a('Voltar', ['index'], ['class' => 'btn btn-outline-burgundy']) ?>
                    </div>

                    <ul class="list-unstyled mb-4" style="color: var(--text-dark); line-height: 2;">
                        <?php if ($local !== null): ?>
                            <li><strong>Espaço:</strong> <?= Html::a(Html::encode($local->nome), ['/site/espaco-detalhe', 'id' => $local->id], ['class' => 'link-burgundy']) ?></li>
                            <li><strong>Localização:</strong> <?= Html::encode($local->morada) ?>, <?= Html::encode($local->cidade) ?></li>
                        <?php endif; ?>
                        <li><strong>Tipo de Evento:</strong> <?= Html::encode($model->tipoEvento->nome ?? '—') ?></li>
                        <li><strong>Dia do Evento:</strong> <?= Html::encode(date('d/m/Y', strtotime($model->data_inicio))) ?></li>
                        <li><strong>Nº de Convidados:</strong> <?= (int) $model->num_estimado_pessoas ?> pessoas</li>
                    </ul>

                    <?php if (!empty($model->descricao)): ?>
                        <div class="p-3 rounded-2 mb-4" style="background-color: var(--bg-color); color: var(--text-dark);">
                            <strong class="d-block mb-1" style="color: var(--burgundy);">Notas:</strong>
                            <?= nl2br(Html::encode($model->descricao)) ?>
                        </div>
                    <?php endif; ?>

                    <div class="p-3 rounded-3 mb-4" style="background-color: var(--bg-color); border: 1px solid var(--burgundy); color: var(--text-dark);">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Aluguer base do espaço</span>
                            <span><?= Yii::$app->formatter->asCurrency($estimativa['preco_espaco'], 'EUR') ?></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Preço base por pessoa</span>
                            <span><?= Yii::$app->formatter->asCurrency($estimativa['total_pessoas'], 'EUR') ?></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Serviços extra</span>
                            <span><?= Yii::$app->formatter->asCurrency($estimativa['total_servicos'], 'EUR') ?></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Taxa de organização</span>
                            <span><?= Yii::$app->formatter->asCurrency($estimativa['taxa_organizacao'], 'EUR') ?></span>
                        </div>
                        <div class="d-flex justify-content-between small pb-2 mb-2" style="border-bottom: 1px solid rgba(31, 25, 22, 0.18);">
                            <span>Taxa de plataforma (5%)</span>
                            <span><?= Yii::$app->formatter->asCurrency($estimativa['taxa_plataforma'], 'EUR') ?></span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total Estimado</span>
                            <span style="color: var(--burgundy);"><?= Yii::$app->formatter->asCurrency($estimativa['total'], 'EUR') ?></span>
                        </div>
                    </div>

                    <?php if ($model->estado === Evento::ESTADO_RASCUNHO): ?>
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <?= Html::a('Editar Reserva', ['update', 'id' => $model->id], ['class' => 'btn btn-burgundy']) ?>
                            <?= Html::a('Cancelar Pedido', ['cancel', 'id' => $model->id], [
                                'class' => 'btn btn-cancelar-suave btn-sm align-items-center justify-content-center js-btn-cancelar',
                                'data' => [
                                    'confirm' => 'Tem a certeza que pretende cancelar este pedido de reserva?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
