<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\Offcanvas;
use yii\helpers\Html;

$icons = [
    'home' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    'espacos' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    'reservar' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    'about' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
    'contact' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    'signup' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>',
    'login' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>',
    'logout' => '<svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
];

$isGuest = Yii::$app->user->isGuest;
$username = Html::encode((string) Yii::$app->user->identity?->username);

$desktopItems = [
    ['label' => 'Home', 'url' => ['/site/index']],
    ['label' => 'Espaços', 'url' => ['/site/espacos']],
    ['label' => 'As Minhas Reservas', 'url' => ['/reserva/index'], 'visible' => !$isGuest],
    ['label' => 'Sobre nós', 'url' => ['/site/about']],
    ['label' => 'Contactos', 'url' => ['/site/contact']],
];

$desktopAuthItems = [
    [
        'label' => 'Login',
        'url' => ['/site/login'],
        'linkOptions' => ['class' => 'nav-link nav-link-login'],
        'visible' => $isGuest,
    ],
    [
        'label' => 'Registar',
        'url' => ['/site/signup'],
        'linkOptions' => ['class' => 'btn btn-burgundy nav-cta ms-md-2'],
        'visible' => $isGuest,
    ],
    [
        'label' => 'Sair (' . $username . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'btn btn-outline-burgundy nav-cta ms-md-2',
        ],
        'visible' => !$isGuest,
    ],
];

$mobileItems = [
    ['label' => $icons['home'] . '<span>Home</span>', 'url' => ['/site/index']],
    ['label' => $icons['espacos'] . '<span>Espaços</span>', 'url' => ['/site/espacos']],
    ['label' => $icons['reservar'] . '<span>As Minhas Reservas</span>', 'url' => ['/reserva/index'], 'visible' => !$isGuest],
    ['label' => $icons['about'] . '<span>Sobre nós</span>', 'url' => ['/site/about']],
    ['label' => $icons['contact'] . '<span>Contactos</span>', 'url' => ['/site/contact']],
    [
        'label' => $icons['login'] . '<span>Login</span>',
        'url' => ['/site/login'],
        'visible' => $isGuest,
    ],
    [
        'label' => $icons['signup'] . '<span>Registar</span>',
        'url' => ['/site/signup'],
        'linkOptions' => ['class' => 'nav-link sidebar-link-cta'],
        'visible' => $isGuest,
    ],
    [
        'label' => $icons['logout'] . '<span>Sair (' . $username . ')</span>',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link sidebar-link-logout',
        ],
        'visible' => !$isGuest,
    ],
];

$brand = Html::img(
    Yii::getAlias('@web/') . Yii::$app->params['LogoUrl'],
    ['alt' => '', 'height' => '32', 'class' => 'd-inline-block align-middle me-2', 'aria-hidden' => 'true']
) . Html::tag('span', Html::encode(Yii::$app->name), ['class' => 'font-serif fw-bold']);
?>
<header id="header">
    <nav class="navbar navbar-expand-md navbar-custom fixed-top" aria-label="Navegação principal">
        <div class="container">
            <?= Html::a($brand, Yii::$app->homeUrl, ['class' => 'navbar-brand brand-logo d-flex align-items-center']) ?>

            <?= Html::button(
                '<span class="navbar-toggler-icon" aria-hidden="true"></span>',
                [
                    'class' => 'navbar-toggler navbar-toggler-custom d-md-none',
                    'type' => 'button',
                    'data-bs-toggle' => 'offcanvas',
                    'data-bs-target' => '#mobileSidebar',
                    'aria-controls' => 'mobileSidebar',
                    'aria-label' => 'Abrir menu de navegação',
                ]
            ) ?>

            <div class="collapse navbar-collapse d-none d-md-flex" id="navbarDesktop">
                <?= Nav::widget([
                    'options' => ['class' => 'navbar-nav mx-auto gap-md-1'],
                    'encodeLabels' => false,
                    'items' => $desktopItems,
                ]) ?>
                <?= Nav::widget([
                    'options' => ['class' => 'navbar-nav align-items-md-center gap-md-1'],
                    'encodeLabels' => false,
                    'items' => $desktopAuthItems,
                ]) ?>
            </div>
        </div>
    </nav>

    <?php Offcanvas::begin([
        'id' => 'mobileSidebar',
        'placement' => Offcanvas::PLACEMENT_START,
        'title' => $brand,
        'options' => [
            'class' => 'mobile-sidebar d-md-none',
            'aria-label' => 'Menu lateral de navegação',
        ],
        'headerOptions' => ['class' => 'offcanvas-header mobile-sidebar-header'],
        'bodyOptions' => ['class' => 'offcanvas-body mobile-sidebar-body'],
        'closeButton' => ['aria-label' => 'Fechar menu de navegação'],
    ]); ?>
        <?= Nav::widget([
            'options' => ['class' => 'nav flex-column mobile-sidebar-nav'],
            'encodeLabels' => false,
            'items' => $mobileItems,
        ]) ?>
    <?php Offcanvas::end(); ?>
</header>
