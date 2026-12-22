<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Criar Conta';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Crie a sua conta gratuita na EventLink para reservar espaços e planear o seu próximo evento.';
$this->params['meta_keywords'] = 'eventlink, registar, criar conta, reservas, eventos';

$iconUser = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$iconMail = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>';
$iconLock = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';

$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text bg-white" style="color: var(--burgundy);" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;

$labelOptions = ['class' => 'form-label fw-semibold small', 'style' => 'color: var(--text-dark);'];
?>
<div class="site-signup d-flex align-items-center justify-content-center py-5 mt-3">
    <div class="card border-0 shadow-sm overflow-hidden" style="max-width: 860px; width: 100%; border-radius: 12px; background-color: var(--card-bg);">
        <div class="row g-0">

            <div class="col-md-5 d-none d-md-flex text-white" style="background-color: var(--burgundy);">
                <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100">
                    <div>
                        <span class="d-block small text-uppercase fw-semibold mb-2" style="letter-spacing: 0.12em; opacity: 0.85;">
                            EventLink
                        </span>
                        <h2 class="font-serif h3 fw-normal mb-3" style="line-height: 1.25;">
                            Comece a planear<br>o seu evento
                        </h2>
                        <p class="small mb-0" style="opacity: 0.85; line-height: 1.6;">
                            Crie a sua conta gratuita para explorar espaços exclusivos, pedir orçamentos e gerir as suas reservas.
                        </p>
                    </div>

                    <div class="text-center my-4">
                        <?= Html::img(
                            Yii::getAlias('@web/images/logo-white.png'),
                            [
                                'alt' => 'EventLink',
                                'class' => 'img-fluid',
                                'style' => 'max-height: 76px; opacity: 0.95;',
                                'onerror' => "this.style.display='none'",
                            ],
                        ) ?>
                    </div>

                    <div class="pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.2);">
                        <span class="d-block small text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.08em; opacity: 0.75;">
                            Reservas
                        </span>
                        <p class="small fw-semibold mb-3">
                            Acompanhe todos os seus pedidos num só lugar
                        </p>
                        <span class="d-block small text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.08em; opacity: 0.75;">
                            Já tem conta?
                        </span>
                        <?= Html::a(
                            'Iniciar sessão &rarr;',
                            ['site/login'],
                            ['class' => 'small fw-semibold text-white text-decoration-underline'],
                        ) ?>
                    </div>
                </div>
            </div>

            <div class="col-md-7" style="background-color: var(--card-bg);">
                <div class="p-4 p-lg-5">
                    <div class="mb-4">
                        <h1 class="font-serif h2 fw-normal mb-1" style="color: var(--text-dark);">
                            <?= Html::encode($this->title) ?>
                        </h1>
                        <p class="small mb-0" style="color: var(--text-muted);">
                            Preencha os campos abaixo para começar.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'username', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, $iconUser),
                            'inputOptions' => [
                                'autofocus' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Nome de utilizador',
                            ],
                        ])->textInput()->label('Nome de utilizador', $labelOptions) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'email', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, $iconMail),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'email@exemplo.com',
                            ],
                        ])->textInput()->label('Endereço de e-mail', $labelOptions) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, $iconLock),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Palavra-passe',
                            ],
                        ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>
                    </div>

                    <div class="d-grid mb-3">
                        <?= Html::submitButton(
                            'Criar conta',
                            [
                                'class' => 'btn btn-burgundy btn-lg rounded-2',
                                'name' => 'signup-button',
                                'style' => 'min-height: 46px; font-size: 0.95rem; font-weight: 600;',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-center mt-3 small d-md-none" style="color: var(--text-muted);">
                        Já tem conta? <?= Html::a('Iniciar sessão', ['site/login'], ['class' => 'link-burgundy fw-semibold']) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
