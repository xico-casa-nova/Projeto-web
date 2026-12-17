<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Local $model */

$this->title = 'Novo Espaço';
$this->params['breadcrumbs'][] = ['label' => 'Espaços', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="local-create">
    <div class="box box-success">
        <div class="box-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>
</div>
