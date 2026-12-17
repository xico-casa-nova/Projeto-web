<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Evento $model */

$tituloEvento = $model->titulo ?: ('Evento #' . $model->id);
$this->title = 'Editar Evento: ' . $tituloEvento;
$this->params['breadcrumbs'][] = ['label' => 'Eventos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $tituloEvento, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="evento-update">
    <div class="box box-primary">
        <div class="box-body">
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        </div>
    </div>
</div>
