<?php

declare(strict_types=1);

/** @var \yii\web\View $this */
/** @var string $content */

use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\bootstrap5\Html;

BootstrapAsset::register($this);
BootstrapPluginAsset::register($this);
$this->registerCssFile('@web/css/site.css?v=' . filemtime(Yii::getAlias('@webroot/css/site.css')), [
    'depends' => [BootstrapAsset::class],
]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100" style="background-color: var(--bg-color);">
<?php $this->beginBody() ?>

<main role="main" class="my-auto">
    <?= $content ?>
</main>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
