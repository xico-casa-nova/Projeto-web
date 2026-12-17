<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Local $model */
/** @var yii\widgets\ActiveForm $form */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$colClass = $model->isNewRecord ? 'col-md-6' : 'col-md-4';
?>

<div class="local-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nome')->textInput(['maxlength' => true, 'placeholder' => 'Ex: Quinta do Vale']) ?>

    <?= $form->field($model, 'descricao')->textarea(['rows' => 4, 'placeholder' => 'Breve descrição do espaço...']) ?>

    <?= $form->field($model, 'foto_capa_url')->textInput(['maxlength' => true, 'placeholder' => 'https://exemplo.com/imagem.jpg']) ?>

    <?= $form->field($model, 'morada')->textInput(['maxlength' => true, 'placeholder' => 'Rua, número, freguesia']) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'cidade')->textInput(['maxlength' => true, 'placeholder' => 'Ex: Leiria']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'codigo_postal')->textInput(['maxlength' => true, 'placeholder' => 'Ex: 2400-001']) ?>
        </div>
    </div>

    <div class="row">
        <div class="<?= $colClass ?>">
            <?= $form->field($model, 'capacidade_total')->input('number', ['min' => 1]) ?>
        </div>
        <div class="<?= $colClass ?>">
            <?= $form->field($model, 'preco_aluguer_base')->textInput(['inputmode' => 'decimal', 'placeholder' => '0.00']) ?>
        </div>
        <?php if (!$model->isNewRecord): ?>
            <div class="<?= $colClass ?>">
                <?= $form->field($model, 'ativo')->dropDownList([
                    1 => 'Ativo',
                    0 => 'Inativo',
                ]) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
