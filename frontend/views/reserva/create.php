<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Evento $model */
/** @var array<int, string> $tiposEvento */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Fazer Reserva';
$this->params['breadcrumbs'][] = ['label' => 'As Minhas Reservas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reserva-create py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="background-color: var(--card-bg); border-radius: 12px;">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h1 class="font-serif h2 fw-bold mb-2" style="color: var(--burgundy);">
                            <?= Html::encode($this->title) ?>
                        </h1>
                        <p class="mb-0" style="color: var(--text-dark);">
                            Preencha os dados abaixo para submeter o seu pedido de reserva.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'reserva-form']); ?>

                    <?= $form->field($model, 'local_id')->hiddenInput()->label(false) ?>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <?= $form->field($model, 'titulo')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Ex.: Casamento Ana & Pedro, Conferência Anual...',
                            ]) ?>
                        </div>

                        <div class="col-md-4">
                            <?= $form->field($model, 'tipo_evento_id')->dropDownList($tiposEvento, [
                                'prompt' => 'Selecione o tipo...',
                            ])->label('Tipo de Evento') ?>
                        </div>

                        <div class="col-md-4">
                            <?= $form->field($model, 'data_inicio')->input('date', [
                                'min' => date('Y-m-d'),
                                'value' => $model->data_inicio ? date('Y-m-d', strtotime($model->data_inicio)) : '',
                            ])->label('Dia do Evento') ?>
                        </div>

                        <div class="col-md-4">
                            <?= $form->field($model, 'num_estimado_pessoas')->input('number', [
                                'min' => 1,
                                'placeholder' => 'Ex.: 120',
                            ]) ?>
                        </div>

                        <div class="col-md-12">
                            <?= $form->field($model, 'descricao')->textarea([
                                'rows' => 4,
                                'placeholder' => 'Detalhes adicionais, requisitos especiais, catering, decoração...',
                            ]) ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                        <?= Html::a('Cancelar', ['/site/espacos'], ['class' => 'btn btn-outline-burgundy']) ?>
                        <?= Html::submitButton('Submeter Reserva', [
                            'class' => 'btn btn-burgundy px-4',
                            'style' => 'min-height: 44px; font-size: 0.95rem;',
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
