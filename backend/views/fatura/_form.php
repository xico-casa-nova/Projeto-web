<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Fatura $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="fatura-form">
/**NAO USAR ESTE FICHEIRO */
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'evento_id')->textInput() ?>

    <?= $form->field($model, 'cliente_id')->textInput() ?>

    <?= $form->field($model, 'estado')->dropDownList([ 'pendente' => 'Pendente', 'paga' => 'Paga', 'vencida' => 'Vencida', 'anulada' => 'Anulada', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'valor_liquido')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'valor_iva')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'valor_total')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'data_emissao')->textInput() ?>

    <?= $form->field($model, 'data_vencimento')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
