<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Iniciar Sessão';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Inicie sessão na sua conta EventLink para gerir e efetuar reservas.';
$this->params['meta_keywords'] = 'eventlink, login, iniciar sessão, conta';

$userIcon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$lockIcon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';

$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" style="background-color: var(--bg-color); color: var(--burgundy);" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small', 'style' => 'color: var(--text-dark);'];
?>

<div class="site-login py-5 mt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm overflow-hidden rounded-3">
                    <div class="row g-0">
                        <!-- Banner lateral -->
                        <div class="col-md-5 text-white d-flex flex-column justify-content-between p-4 p-lg-5" style="background-color: var(--burgundy);">
                            <div>
                                <span class="d-block text-uppercase small fw-semibold mb-2" style="letter-spacing: 1.5px;">
                                    EventLink
                                </span>
                                <h2 class="font-serif fw-normal h3 mb-3">
                                    Bem-vindo de volta
                                </h2>
                                <p class="small mb-4" style="line-height: 1.6;">
                                    Aceda à sua conta para consultar as suas reservas, pedir orçamentos e planear o seu próximo evento.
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
                                    <span class="d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Reservas</span>
                                    <span class="fw-semibold">Acompanhe todos os seus pedidos num só lugar</span>
                                </div>
                            </div>
                        </div>

                        <!-- Formulário de Login -->
                        <div class="col-md-7 p-4 p-lg-5" style="background-color: var(--card-bg);">
                            <h1 class="font-serif fw-normal h3 mb-1" style="color: var(--text-dark);">
                                <?= Html::encode($this->title) ?>
                            </h1>
                            <p class="small mb-4" style="color: var(--text-dark);">
                                Introduza as suas credenciais para continuar.
                            </p>

                            <?php if (Yii::$app->session->hasFlash('error')): ?>
                                <div class="alert alert-danger d-flex align-items-center small py-2 px-3 mb-3 rounded-3" role="alert">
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
                                        'style' => 'min-height: 44px;',
                                        'placeholder' => 'Nome de utilizador',
                                        'autofocus' => true,
                                    ],
                                ])->textInput()->label('Nome de utilizador', $labelOptions) ?>
                            </div>

                            <div class="mb-3">
                                <?= $form->field($model, 'password', [
                                    'options' => ['class' => 'mb-0'],
                                    'template' => sprintf($htmlIcon, $lockIcon),
                                    'errorOptions' => ['class' => 'invalid-feedback d-block'],
                                    'inputOptions' => [
                                        'class' => 'form-control',
                                        'style' => 'min-height: 44px;',
                                        'placeholder' => 'Palavra-passe',
                                    ],
                                ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>
                            </div>

                            <div class="mb-4">
                                <?= $form->field($model, 'rememberMe')->checkbox([
                                    'label' => 'Manter sessão iniciada',
                                    'class' => 'form-check-input checkbox-burgundy',
                                ]) ?>
                            </div>

                            <div class="d-grid mb-3">
                                <?= Html::submitButton(
                                    'Entrar',
                                    [
                                        'class' => 'btn btn-burgundy btn-lg rounded-3',
                                        'style' => 'min-height: 48px; font-size: 1rem;',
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