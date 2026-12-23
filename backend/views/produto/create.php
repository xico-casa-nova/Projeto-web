<?php

$this->title = 'Criar Serviço Extra';
$this->params['breadcrumbs'][] = ['label' => 'Serviços Extra', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="produto-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
