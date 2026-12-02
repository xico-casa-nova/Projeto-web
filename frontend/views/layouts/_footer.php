<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$isGuest = Yii::$app->user->isGuest;
$navLinks = [
    ['label' => 'Home', 'url' => ['/site/index']],
    ['label' => 'Espaços', 'url' => ['/site/espacos']],
    ['label' => 'Sobre nós', 'url' => ['/site/about']],
    ['label' => 'Contactos', 'url' => ['/site/contact']],
];
?>
<footer id="footer" class="site-footer mt-auto" role="contentinfo">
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
                <p class="footer-description mb-0">
                    A sua festa merece um lugar à altura. Encontre e reserve espaços exclusivos para eventos inesquecíveis.
                </p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h2 class="footer-heading">Navegação</h2>
                <nav aria-label="Navegação do rodapé">
                    <ul class="list-unstyled footer-links mb-0">
                        <?php foreach ($navLinks as $item): ?>
                            <li>
                                <?= Html::a($item['label'], $item['url'], ['class' => 'footer-link']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <div class="col-lg-4 col-md-12">
                <h2 class="footer-heading">Conta &amp; Suporte</h2>
                <ul class="list-unstyled footer-links mb-0">
                    <?php if ($isGuest): ?>
                        <li><?= Html::a('Iniciar sessão', ['/site/login'], ['class' => 'footer-link']) ?></li>
                        <li><?= Html::a('Criar conta', ['/site/signup'], ['class' => 'footer-link']) ?></li>
                    <?php else: ?>
                        <li>
                            <?= Html::a(
                                'Terminar sessão (' . Html::encode((string) Yii::$app->user->identity?->username) . ')',
                                ['/site/logout'],
                                ['class' => 'footer-link', 'data-method' => 'post']
                            ) ?>
                        </li>
                    <?php endif; ?>
                    <li><?= Html::a('Fale connosco', ['/site/contact'], ['class' => 'footer-link']) ?></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
