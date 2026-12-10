<?php

use common\models\Evento;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<?php /** @var Evento $model */ ?>

<div class="evento-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'cliente_id')->textInput() ?>

    <?= $form->field($model, 'local_id')->textInput() ?>

    <?= $form->field($model, 'tipo_evento_id')->textInput() ?>

    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descricao')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'num_estimado_pessoas')->textInput() ?>

    <?= $form->field($model, 'estado')->dropDownList(Evento::optsEstado()) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>