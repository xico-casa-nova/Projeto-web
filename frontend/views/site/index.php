<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\StringHelper;

$locais = $locais ?? [];

$this->title = 'EventLink - A sua festa merece um lugar à altura';
$this->params['meta_description'] = 'EventLink é a sua plataforma de referência para encontrar propriedades exclusivas para festas, casamentos e eventos. Descubra locais únicos com preços por pessoa e serviços personalizados, a partir de 45,00 € por convidado. Explore as nossas propriedades e torne o seu evento inesquecível.';
$this->params['meta_keywords'] = 'yii, yii2, php, framework, web application, high-performance';
?>
<!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="col-lg-7 text-white">
                <span class="hero-subtitle d-block mb-3">FESTAS &bull; CASAMENTOS &bull; MEETINGS</span>
                <h1 class="hero-title font-serif mb-4">A melhor empresa de gestão de eventos</h1>
                <p class="hero-description mb-4">
                    Personalize o seu evento como desejar! <br> Escolha a partir de uma imensa variedade de espaços
                </p>
                <a href="#propriedades" class="btn btn-burgundy">Ver propriedades</a>
            </div>

        </div>
    </div>
</section>

<section id="propriedades" class="py-5">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-baseline mb-4">
            <h2 class="font-serif fs-2 fw-normal mb-0">As nossas propriedades</h2>
            <?= Html::a('Ver todas &rarr;', ['site/espacos'], ['class' => 'link-burgundy']) ?>
        </div>

        <!-- Validação se existem locais para apresentar -->
        <?php if (empty($locais)): ?>
            <div class="text-center py-5 rounded" style="background-color: var(--card-bg); border: 1px solid rgba(0, 0, 0, 0.05);">
                <h3 class="h5 font-serif mb-2" style="color: var(--text-dark);">Sem propriedades em destaque</h3>
                <p class="mb-0" style="color: var(--text-muted);">De momento não existem espaços ativos para apresentar.</p>
            </div>
            <!-- Caso existam locais, apresenta-os em cards -->
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($locais as $local): ?>
                    <?php
                    $imagemPrincipal = $local->foto_capa_url ?: ($local->localFotos[0]->foto_url ?? null);
                    $totalFotos = count($local->localFotos);
                    ?>
                    <div class="col-md-4">
                        <div class="property-card">
                            <div>
                                <?php if ($imagemPrincipal): ?>
                                    <div class="position-relative mb-3">
                                        <img
                                            src="<?= Html::encode($imagemPrincipal) ?>"
                                            alt="<?= Html::encode($local->nome) ?>"
                                            class="w-100 rounded"
                                            style="height: 200px; object-fit: cover;">
                                        <?php if ($totalFotos > 0): ?>
                                            <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2">
                                                +<?= $totalFotos ?> <?= $totalFotos === 1 ? 'foto' : 'fotos' ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="card-location"><?= Html::encode($local->cidade) ?></div>
                                <h3 class="card-title font-serif"><?= Html::encode($local->nome) ?></h3>
                                <p class="card-desc mb-0">
                                    <?= Html::encode(StringHelper::truncate($local->descricao ?? 'Sem descrição detalhada.', 110)) ?>
                                </p>
                            </div>

                            <div class="card-price d-flex justify-content-between align-items-baseline">
                                <div>
                                    <?= Yii::$app->formatter->asCurrency($local->preco_aluguer_base, 'EUR') ?> <span>&bull; até <?= Html::encode((string)$local->capacidade_total) ?></span>
                                </div>
                                <?= Html::a('Ver detalhes &rarr;', ['site/espaco-detalhe', 'id' => $local->id], ['class' => 'link-burgundy']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>