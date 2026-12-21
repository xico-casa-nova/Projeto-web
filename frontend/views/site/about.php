<?php

declare(strict_types=1);

use yii\helpers\Html;

$this->title = 'Sobre Nós';
$this->params['meta_description'] = 'Conheça a EventLink, a plataforma dedicada a encontrar e gerir o espaço ideal para o seu evento.';
$this->params['meta_keywords'] = 'eventlink, eventos, espaços, festas, reservas';
?>

<div class="site-about py-5 mt-2">
    <div class="row align-items-center g-5 mb-5 pb-4" style="border-bottom: 1px solid rgba(31, 25, 22, 0.1);">
        <div class="col-lg-7">
            <span class="d-inline-block text-uppercase fw-semibold mb-3" style="color: var(--burgundy); font-size: 0.78rem; letter-spacing: 0.12em;">
                A Nossa História
            </span>
            <h1 class="font-serif display-5 fw-bold mb-4" style="color: var(--burgundy); line-height: 1.15;">
                Sobre a EventLink
            </h1>
            <p class="lead mb-3" style="color: var(--text-dark); line-height: 1.7;">
                A <strong>EventLink</strong> nasceu para simplificar a ligação entre quem procura o cenário perfeito para celebrar e os melhores espaços para eventos.
            </p>
            <p class="mb-4" style="color: var(--text-muted); line-height: 1.75; font-size: 1rem;">
                Seja um casamento, um aniversário, uma conferência empresarial ou um jantar privado, reunimos numa única plataforma a reserva do espaço, a escolha de serviços complementares e uma gestão transparente de todo o processo.
            </p>
            <div class="d-flex flex-wrap gap-3 pt-2">
                <?= Html::a('Explorar espaços', ['/site/espacos'], [
                    'class' => 'btn btn-burgundy d-inline-flex align-items-center justify-content-center',
                    'style' => 'min-height: 46px; padding: 0 28px; font-size: 0.95rem; border-radius: 6px;',
                ]) ?>
                <?= Html::a('Fale Connosco', ['/site/contact'], [
                    'class' => 'btn btn-outline-burgundy d-inline-flex align-items-center justify-content-center',
                    'style' => 'min-height: 46px; padding: 0 28px; font-size: 0.95rem; border-radius: 6px;',
                ]) ?>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 p-md-5" style="background-color: var(--card-bg); border-radius: 12px; border: 1px solid rgba(31, 25, 22, 0.08) !important;">
                <h2 class="h4 font-serif fw-bold mb-4" style="color: var(--burgundy);">
                    Porquê escolher a EventLink?
                </h2>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-4">
                    <li class="ps-3" style="border-left: 3px solid var(--burgundy);">
                        <strong class="d-block mb-1" style="color: var(--text-dark); font-size: 1rem;">Espaços Selecionados</strong>
                        <p class="small mb-0" style="color: var(--text-muted); line-height: 1.6;">
                            Consulte capacidade, localização, fotografias reais e valores base antes de reservar.
                        </p>
                    </li>
                    <li class="ps-3" style="border-left: 3px solid var(--burgundy);">
                        <strong class="d-block mb-1" style="color: var(--text-dark); font-size: 1rem;">Tudo num Só Lugar</strong>
                        <p class="small mb-0" style="color: var(--text-muted); line-height: 1.6;">
                            Associe produtos e serviços extra diretamente ao seu evento sem complicações.
                        </p>
                    </li>
                    <li class="ps-3" style="border-left: 3px solid var(--burgundy);">
                        <strong class="d-block mb-1" style="color: var(--text-dark); font-size: 1rem;">Gestão Clara e Segura</strong>
                        <p class="small mb-0" style="color: var(--text-muted); line-height: 1.6;">
                            Acompanhe o estado do seu evento e toda a faturação associada de forma simples.
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <span class="d-inline-block text-uppercase fw-semibold mb-2" style="color: var(--burgundy); font-size: 0.78rem; letter-spacing: 0.12em;">
            Como Funciona
        </span>
        <h2 class="font-serif h2 fw-bold mb-0" style="color: var(--text-dark);">
            O seu evento em três passos simples
        </h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="h-100 p-4 rounded-3 text-center" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.08);">
                <div class="font-serif fw-bold mb-2" style="color: var(--burgundy); font-size: 2rem; line-height: 1;">01</div>
                <h3 class="h5 font-serif fw-bold mb-2" style="color: var(--text-dark);">Escolha o Espaço</h3>
                <p class="small mb-0" style="color: var(--text-muted); line-height: 1.65;">
                    Compare lotação, localização e condições para encontrar o ambiente certo.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="h-100 p-4 rounded-3 text-center" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.08);">
                <div class="font-serif fw-bold mb-2" style="color: var(--burgundy); font-size: 2rem; line-height: 1;">02</div>
                <h3 class="h5 font-serif fw-bold mb-2" style="color: var(--text-dark);">Personalize o Evento</h3>
                <p class="small mb-0" style="color: var(--text-muted); line-height: 1.65;">
                    Defina o tipo de evento, a data e os produtos necessários à medida da ocasião.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="h-100 p-4 rounded-3 text-center" style="background-color: var(--card-bg); border: 1px solid rgba(31, 25, 22, 0.08);">
                <div class="font-serif fw-bold mb-2" style="color: var(--burgundy); font-size: 2rem; line-height: 1;">03</div>
                <h3 class="h5 font-serif fw-bold mb-2" style="color: var(--text-dark);">Celebre sem Preocupações</h3>
                <p class="small mb-0" style="color: var(--text-muted); line-height: 1.65;">
                    Acompanhe todos os detalhes e documentos numa área reservada e intuitiva.
                </p>
            </div>
        </div>
    </div>
</div>
