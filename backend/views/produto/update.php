<?php

$this->title = 'Editar Serviço Extra: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Serviços Extra', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nome, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="produto-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
