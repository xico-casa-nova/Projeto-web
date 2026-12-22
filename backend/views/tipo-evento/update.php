<?php

use yii\helpers\Html;

$this->title = 'Editar Tipo de Evento: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Tipos de Evento', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nome, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="tipo-evento-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
