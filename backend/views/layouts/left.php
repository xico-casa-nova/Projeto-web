<?php

use yii\helpers\Html;
?>
<aside class="main-sidebar">

    <section class="sidebar">

        <div class="user-panel">
            <div class="pull-left image">
                <i class="fa fa-user-circle" style="font-size: 42px; color: #b8c7ce;" aria-hidden="true"></i>
            </div>
            <div class="pull-left info">
                <p><span class="hidden-xs"><?= Html::encode(Yii::$app->user->identity->username ?? 'Convidado') ?></span></p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <?= dmstr\widgets\Menu::widget(
            [
                'options' => ['class' => 'sidebar-menu tree', 'data-widget' => 'tree'],
                'items' => [
                    ['label' => 'NAVEGAÇÃO PRINCIPAL', 'options' => ['class' => 'header']],
                    [
                        'label' => 'Página Inicial',
                        'icon' => 'home',
                        'url' => ['/site/index'],
                    ],
                    [
                        'label' => 'Espaços',
                        'icon' => 'building',
                        'url' => ['/local/index'],
                    ],
                    [
                        'label' => 'Eventos',
                        'icon' => 'calendar',
                        'url' => ['/evento/index'],
                    ],
                    [
                        'label' => 'Tipos de Evento',
                        'icon' => 'tags',
                        'url' => ['/tipo-evento/index'],
                    ],
                    [
                        'label' => 'Utilizadores',
                        'icon' => 'users',
                        'url' => ['/user/index'],
                        'visible' => Yii::$app->user->can('manageUsers'),
                    ],
                    ['label' => 'Login', 'url' => ['/site/login'], 'visible' => Yii::$app->user->isGuest],
                ],
            ]
        ) ?>

    </section>

</aside>
