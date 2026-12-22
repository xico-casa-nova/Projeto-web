<?php

use yii\helpers\Html;

$this->title = 'Criar Tipo de Evento';
$this->params['breadcrumbs'][] = ['label' => 'Tipos de Evento', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipo-evento-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
