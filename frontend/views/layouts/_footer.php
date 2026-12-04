<?php

declare(strict_types=1);

use yii\helpers\Html;

$isGuest = Yii::$app->user->isGuest;

$navLinks = [
    ['label' => 'Home', 'url' => ['/site/index']],
    ['label' => 'Espaços', 'url' => ['/site/espacos']],
    ['label' => 'Sobre nós', 'url' => ['/site/about']],
    ['label' => 'Contactos', 'url' => ['/site/contact']],
];

$eventLinks = [
    ['label' => 'Casamentos', 'url' => ['/site/espacos']],
    ['label' => 'Eventos Corporativos', 'url' => ['/site/espacos']],
    ['label' => 'Festas Privadas', 'url' => ['/site/espacos']],
    ['label' => 'Ver todos os espaços', 'url' => ['/site/espacos']],
];
?>
<footer id="footer" class="site-footer mt-auto border-top" style="border-color: rgba(0, 0, 0, 0.06) !important;" role="contentinfo">
    <div class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-5 col-md-6">
                <?= Html::a(
                    Html::img(
                        Yii::getAlias('@web/') . Yii::$app->params['LogoUrl'],
                        ['alt' => '', 'height' => '32', 'class' => 'me-2', 'aria-hidden' => 'true']
                    ) . Html::tag('span', Html::encode(Yii::$app->name), ['class' => 'font-serif fw-bold']),
                    Yii::$app->homeUrl,
                    ['class' => 'footer-brand d-inline-flex align-items-center mb-3']
                ) ?>
                <p class="footer-description mb-3" style="max-width: 360px;">
                    A sua festa merece um lugar à altura. Encontre e reserve espaços exclusivos para eventos inesquecíveis.
                </p>
                <?= Html::a('Explorar catálogo &rarr;', ['/site/espacos'], ['class' => 'link-burgundy']) ?>
            </div>

            <div class="col-lg-2 col-md-6">
                <h2 class="footer-heading">Navegação</h2>
                <nav aria-label="Navegação do rodapé">
                    <ul class="list-unstyled footer-links d-flex flex-column gap-2 mb-0">
                        <?php foreach ($navLinks as $item): ?>
                            <li>
                                <?= Html::a($item['label'], $item['url'], ['class' => 'footer-link']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <div class="col-lg-2 col-md-6">
                <h2 class="footer-heading">Eventos</h2>
                <ul class="list-unstyled footer-links d-flex flex-column gap-2 mb-0">
                    <?php foreach ($eventLinks as $item): ?>
                        <li>
                            <?= Html::a($item['label'], $item['url'], ['class' => 'footer-link']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h2 class="footer-heading">Área de Cliente</h2>
                <ul class="list-unstyled footer-links d-flex flex-column gap-2 mb-0">
                    <?php if ($isGuest): ?>
                        <li><?= Html::a('Iniciar sessão', ['/site/login'], ['class' => 'footer-link']) ?></li>
                        <li><?= Html::a('Criar conta gratuita', ['/site/signup'], ['class' => 'footer-link']) ?></li>
                    <?php else: ?>
                        <li>
                            <?= Html::a(
                                'Terminar sessão (' . Html::encode((string) Yii::$app->user->identity?->username) . ')',
                                ['/site/logout'],
                                ['class' => 'footer-link', 'data-method' => 'post']
                            ) ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-4 mt-5 border-top small" style="border-color: rgba(0, 0, 0, 0.06) !important; color: var(--text-muted);">
            <span>&copy; <?= date('Y') ?> <?= Html::encode(Yii::$app->name) ?>. Todos os direitos reservados.</span>
            <span>Plataforma de reserva e gestão de espaços para eventos</span>
        </div>
    </div>
</footer>
