<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Local $model */

$this->title = 'Editar Espaço: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Espaços', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nome, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="local-update">
    <div class="box box-primary">
        <div class="box-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>
</div>
