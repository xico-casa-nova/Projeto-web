<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Administração — Iniciar Sessão';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.site-login .form-check-input:checked,
.site-login .form-check-input.is-valid:checked {
    background-color: #1e293b;
    border-color: #1e293b;
}
.site-login .form-check-input.is-valid {
    border-color: #cbd5e1;
}
.site-login .form-check-input:focus {
    border-color: #1e293b;
    box-shadow: 0 0 0 0.2rem rgba(30, 41, 59, 0.15);
}
CSS);

$userIcon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$lockIcon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
$shieldIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>';

$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" style="background-color: #f8fafc; color: #334155; border-color: #cbd5e1;" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small', 'style' => 'color: #1e293b;'];
?>

<div class="site-login d-flex align-items-center justify-content-center py-5" style="min-height: 85vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="card border-0 shadow overflow-hidden rounded-3">
                    <div class="row g-0">
                        <div class="col-md-5 text-white d-flex flex-column justify-content-between p-4 p-lg-5" style="background-color: #1e293b;">
                            <div>
                                <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded mb-4" style="background-color: rgba(255,255,255,0.1); font-size: 0.72rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    <?= $shieldIcon ?>
                                    <span>Acesso Restrito</span>
                                </div>

                                <div class="mb-4">
                                    <?= Html::img(
                                        Yii::getAlias('@web/logo2.webp'),
                                        [
                                            'alt' => 'EventLink',
                                            'class' => 'img-fluid',
                                            'style' => 'max-height: 64px;',
                                        ]
                                    ) ?>
                                </div>

                                <h2 class="fw-semibold h4 mb-2" style="letter-spacing: -0.01em;">
                                    EventLink Backoffice
                                </h2>
                                <p class="small mb-0" style="color: #94a3b8; line-height: 1.6;">
                                    Painel de gestão de espaços, pedidos de reserva, utilizadores e tipos de evento.
                                </p>
                            </div>

                            <div class="pt-4 mt-4 border-top" style="border-color: rgba(255,255,255,0.12) !important;">
                                <p class="small mb-0" style="color: #64748b; font-size: 0.75rem;">
                                    Reservado a administradores e gestores autorizados.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-lg-5 bg-white">
                            <h1 class="fw-bold h4 mb-1" style="color: #0f172a;">
                                Iniciar Sessão
                            </h1>
                            <p class="small mb-4" style="color: #64748b;">
                                Introduza as suas credenciais de administração.
                            </p>

                            <?php if (Yii::$app->session->hasFlash('error')): ?>
                                <div class="alert alert-danger d-flex align-items-center small py-2 px-3 mb-3 rounded-2" role="alert">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <div>
                                        <?= Html::encode(Yii::$app->session->getFlash('error')) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php $form = ActiveForm::begin([
                                'id' => 'login-form',
                                'action' => ['site/login'],
                            ]); ?>

                            <div class="mb-3">
                                <?= $form->field($model, 'username', [
                                    'options' => ['class' => 'mb-0'],
                                    'template' => sprintf($htmlIcon, $userIcon),
                                    'errorOptions' => ['class' => 'invalid-feedback d-block'],
                                    'inputOptions' => [
                                        'class' => 'form-control',
                                        'style' => 'min-height: 44px; border-color: #cbd5e1;',
                                        'placeholder' => 'Nome de utilizador',
                                        'autofocus' => true,
                                    ],
                                ])->textInput()->label('Utilizador', $labelOptions) ?>
                            </div>

                            <div class="mb-3">
                                <?= $form->field($model, 'password', [
                                    'options' => ['class' => 'mb-0'],
                                    'template' => sprintf($htmlIcon, $lockIcon),
                                    'errorOptions' => ['class' => 'invalid-feedback d-block'],
                                    'inputOptions' => [
                                        'class' => 'form-control',
                                        'style' => 'min-height: 44px; border-color: #cbd5e1;',
                                        'placeholder' => 'Palavra-passe',
                                    ],
                                ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>
                            </div>

                            <div class="mb-4">
                                <?= $form->field($model, 'rememberMe', ['enableClientValidation' => false])->checkbox([
                                    'label' => 'Manter sessão iniciada',
                                    'class' => 'form-check-input',
                                ]) ?>
                            </div>

                            <div class="d-grid">
                                <?= Html::submitButton(
                                    'Aceder ao painel',
                                    [
                                        'class' => 'btn btn-lg rounded-2 text-white fw-semibold',
                                        'style' => 'min-height: 46px; font-size: 0.95rem; background-color: #1e293b; border-color: #1e293b;',
                                        'name' => 'login-button',
                                    ],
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
