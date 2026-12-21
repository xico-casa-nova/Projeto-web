<?php

declare(strict_types=1);

use common\models\Evento;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Json;

$this->title = 'Editar Reserva';
$this->params['breadcrumbs'][] = ['label' => 'As Minhas Reservas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->titulo, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';

$datasOcupadas = Evento::find()
    ->select('DATE(data_inicio)')
    ->where(['local_id' => $model->local_id])
    ->andWhere(['!=', 'estado', Evento::ESTADO_CANCELADO])
    ->andWhere(['!=', 'id', $model->id])
    ->column();

$datasOcupadasJson = Json::encode($datasOcupadas);
$inputDataId = Html::getInputId($model, 'data_inicio');

$this->registerCssFile('https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/flatpickr', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js', ['position' => \yii\web\View::POS_END]);
?>
<div class="reserva-update py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="background-color: var(--card-bg); border-radius: 12px;">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h1 class="font-serif h2 fw-bold mb-2" style="color: var(--burgundy);">
                            <?= Html::encode($this->title) ?>
                        </h1>
                        <p class="mb-0" style="color: var(--text-dark);">
                            Altere os dados do seu pedido de reserva para <?= Html::encode($model->local->nome ?? '') ?>.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'reserva-update-form']); ?>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>
                        </div>

                        <div class="col-md-4">
                            <?= $form->field($model, 'tipo_evento_id')->dropDownList($tiposEvento, [
                                'prompt' => 'Selecione o tipo...',
                            ])->label('Tipo de Evento') ?>
                        </div>

                        <div class="col-md-4">
                            <?= $form->field($model, 'data_inicio')->textInput([
                                'class' => 'form-control',
                                'placeholder' => 'Escolha o dia...',
                                'autocomplete' => 'off',
                                'value' => $model->data_inicio ? date('Y-m-d', strtotime($model->data_inicio)) : '',
                                'style' => 'min-height: 44px; color: var(--text-dark); background-color: #fff;',
                            ])->label('Dia do Evento') ?>
                        </div>

                        <div class="col-md-4">
                            <?= $form->field($model, 'num_estimado_pessoas')->input('number', [
                                'min' => 1,
                            ]) ?>
                        </div>

                        <div class="col-md-12">
                            <?= $form->field($model, 'descricao')->textarea(['rows' => 4]) ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                        <?= Html::a('Voltar', ['view', 'id' => $model->id], ['class' => 'btn btn-outline-burgundy']) ?>
                        <?= Html::submitButton('Guardar Alterações', [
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
<?php
$js = <<<JS
flatpickr('#{$inputDataId}', {
    locale: 'pt',
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'd/m/Y',
    minDate: 'today',
    disable: {$datasOcupadasJson}
});
JS;
$this->registerJs($js, \yii\web\View::POS_READY);
?>
