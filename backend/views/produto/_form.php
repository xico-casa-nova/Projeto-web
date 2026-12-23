<?php

use common\models\Produto;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<div class="produto-form">
    <div class="box box-primary">
        <div class="box-body">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'categoria')->dropDownList(Produto::optsCategoria()) ?>

            <?= $form->field($model, 'tipo_cobranca')->dropDownList(Produto::optsTipoCobranca()) ?>

            <?= $form->field($model, 'preco')->textInput(['type' => 'number', 'step' => '0.01', 'min' => '0']) ?>

            <?= $form->field($model, 'ativo')->dropDownList([1 => 'Ativo', 0 => 'Inativo']) ?>

            <div class="form-group">
                <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
                <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-default']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
