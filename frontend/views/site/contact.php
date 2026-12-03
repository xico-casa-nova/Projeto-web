<?php

declare(strict_types=1);

use frontend\models\ContactForm;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$model = $model ?? new ContactForm();

$this->title = 'Contactos';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Entre em contacto com a equipa da EventLink para esclarecer dúvidas ou planear o seu próximo evento.';
$this->params['meta_keywords'] = 'eventlink, contactos, eventos, espaços, suporte';
$labelOptions = ['class' => 'form-label fw-semibold small', 'style' => 'color: var(--text-dark);'];
?>

<div class="site-contact py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="card-location d-block">Apoio e Informações</span>
            <h1 class="display-5 font-serif fw-normal mb-3" style="color: var(--text-dark);">
                Entre em contacto connosco
            </h1>
            <p class="mx-auto mb-0" style="max-width: 620px; color: var(--text-muted);">
                Estamos disponíveis para ajudar a encontrar o espaço ideal e esclarecer todas as questões sobre o seu evento.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm overflow-hidden rounded-3">
                    <div class="row g-0">
                        <div class="col-md-5 text-white d-flex flex-column justify-content-between p-4 p-lg-5" style="background-color: var(--burgundy);">
                            <div>
                                <span class="d-block text-uppercase small fw-semibold mb-2" style="letter-spacing: 1.5px; opacity: 0.8;">
                                    EventLink
                                </span>
                                <h2 class="font-serif fw-normal h3 mb-3">
                                    Planeamos consigo cada detalhe
                                </h2>
                                <p class="small mb-4" style="opacity: 0.85; line-height: 1.6;">
                                    Quer seja um casamento, um evento corporativo ou uma celebração privada, a nossa equipa responde com brevidade.
                                </p>

                                <div class="text-center my-4">
                                    <?= Html::img(
                                        Yii::getAlias('@web/logo2.webp'),
                                        [
                                            'alt' => 'EventLink',
                                            'class' => 'img-fluid',
                                            'style' => 'max-height: 100px;',
                                        ]
                                    ) ?>
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-3 pt-4 border-top border-white border-opacity-25 small">
                                <div>
                                    <span class="d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px; opacity: 0.75;">Orçamentos</span>
                                    <span class="fw-semibold">Simulação gratuita e sem compromisso</span>
                                </div>
                                <div>
                                    <span class="d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px; opacity: 0.75;">Eventos</span>
                                    <span class="fw-semibold">Casamentos, Corporativo &amp; Celebrações</span>
                                </div>
                                <div>
                                    <span class="d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px; opacity: 0.75;">Catálogo</span>
                                    <?= Html::a('Explorar espaços disponíveis &rarr;', ['site/espacos'], ['class' => 'text-white fw-semibold text-decoration-none']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-lg-5" style="background-color: var(--card-bg);">
                            <h3 class="font-serif fw-normal h4 mb-1" style="color: var(--text-dark);">
                                Envie-nos uma mensagem
                            </h3>
                            <p class="small mb-4" style="color: var(--text-muted);">
                                Preencha o formulário abaixo e entraremos em contacto consigo.
                            </p>

                            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <?= $form->field($model, 'name', [
                                        'options' => ['class' => 'mb-0'],
                                        'inputOptions' => [
                                            'class' => 'form-control',
                                            'placeholder' => 'O seu nome completo',
                                            'autofocus' => true,
                                        ],
                                    ])->label('Nome', $labelOptions) ?>
                                </div>

                                <div class="col-sm-6">
                                    <?= $form->field($model, 'email', [
                                        'options' => ['class' => 'mb-0'],
                                        'inputOptions' => [
                                            'class' => 'form-control',
                                            'placeholder' => 'nome@exemplo.pt',
                                        ],
                                    ])->label('Email', $labelOptions) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <?= $form->field($model, 'subject', [
                                    'options' => ['class' => 'mb-0'],
                                    'inputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Ex: Pedido de informações sobre reservas',
                                    ],
                                ])->label('Assunto', $labelOptions) ?>
                            </div>

                            <div class="mb-4">
                                <?= $form->field($model, 'body', [
                                    'options' => ['class' => 'mb-0'],
                                    'inputOptions' => [
                                        'class' => 'form-control',
                                        'rows' => 4,
                                        'placeholder' => 'Escreva aqui a sua mensagem...',
                                    ],
                                ])->textarea()->label('Mensagem', $labelOptions) ?>
                            </div>

                            <div class="d-flex justify-content-end pt-3 border-top" style="border-color: rgba(0, 0, 0, 0.05) !important;">
                                <?= Html::submitButton(
                                    'Enviar Mensagem',
                                    [
                                        'class' => 'btn btn-burgundy px-4 py-2',
                                        'name' => 'contact-button',
                                    ]
                                ) ?>
                            </div>

                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>