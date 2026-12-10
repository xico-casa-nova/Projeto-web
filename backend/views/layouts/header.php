<?php

use yii\helpers\Html;
?>

<header class="main-header">

    <?= Html::a('<span class="logo-mini">EL</span><span class="logo-lg">' . Html::encode(Yii::$app->name) . '</span>', Yii::$app->homeUrl, ['class' => 'logo']) ?>

    <nav class="navbar navbar-static-top" role="navigation">

        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-user-circle" style="font-size: 20px; margin-right: 5px; vertical-align: middle;"></i>
                        <span class="hidden-xs"><?= Html::encode(Yii::$app->user->identity->username ?? 'Convidado') ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <div style="width: 90px; height: 90px; border-radius: 50%; background-color: rgba(255, 255, 255, 0.2); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 48px; margin: 0 auto;">
                                <i class="fa fa-user"></i>
                            </div>

                            <p>
                                <span><?= Html::encode(Yii::$app->user->identity->username ?? 'Convidado') ?></span>
                                -
                                <span><?= Html::encode(Yii::$app->user->identity->role ?? 'Convidado') ?></span>
                                <small><?= Html::encode(Yii::$app->name) ?></small>
                            </p>
                        </li>
                        <li class="user-footer">
                            <div class="pull-right">
                                <?= Html::a(
                                    'Terminar Sessão',
                                    ['/site/logout'],
                                    ['data-method' => 'post', 'class' => 'btn btn-default btn-flat']
                                ) ?>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
