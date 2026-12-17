<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Evento $model */
/** @var yii\widgets\ActiveForm $form */

use common\models\Local;
use common\models\TipoEvento;
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$clientes = ArrayHelper::map(User::find()->orderBy(['username' => SORT_ASC])->all(), 'id', 'username');
$locais = ArrayHelper::map(Local::find()->orderBy(['nome' => SORT_ASC])->all(), 'id', 'nome');

$tiposLista = TipoEvento::find()->all();
$tiposEvento = [];
foreach ($tiposLista as $tipo) {
    $tiposEvento[$tipo->id] = ArrayHelper::getValue($tipo, 'nome')
        ?? ArrayHelper::getValue($tipo, 'designacao')
        ?? ArrayHelper::getValue($tipo, 'titulo')
        ?? ('Tipo #' . $tipo->id);
}

$estados = method_exists($model, 'optsEstado') ? $model->optsEstado() : [
    'pendente' => 'Pendente',
    'confirmado' => 'Confirmado',
    'em_execucao' => 'Em Execução',
    'concluido' => 'Concluído',
    'cancelado' => 'Cancelado',
];
?>

<div class="evento-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'cliente_id')->dropDownList($clientes, ['prompt' => 'Selecione o cliente...'])->label('Cliente') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'local_id')->dropDownList($locais, ['prompt' => 'Selecione o espaço...'])->label('Espaço') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'tipo_evento_id')->dropDownList($tiposEvento, ['prompt' => 'Selecione o tipo...'])->label('Tipo de Evento') ?>
        </div>
    </div>

    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descricao')->textarea(['rows' => 4]) ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'num_estimado_pessoas')->input('number', ['min' => 1]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'estado')->dropDownList($estados) ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
