<?php

use common\models\Produto;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<div class="produto-search">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'nome') ?>

    <?= $form->field($model, 'categoria')->dropDownList(Produto::optsCategoria(), ['prompt' => 'Todas']) ?>

    <?= $form->field($model, 'tipo_cobranca')->dropDownList(Produto::optsTipoCobranca(), ['prompt' => 'Todos']) ?>

    <?= $form->field($model, 'preco') ?>

    <?= $form->field($model, 'ativo')->dropDownList([1 => 'Sim', 0 => 'Não'], ['prompt' => 'Todos']) ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
