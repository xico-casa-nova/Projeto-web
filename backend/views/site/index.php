<?php

declare(strict_types=1);

/* @var $this yii\web\View */
/* @var $totalLocais int */
/* @var $locaisAtivos int */
/* @var $totalUtilizadores int */
/* @var $capacidadeTotal int */
/* @var $ultimosLocais common\models\Local[] */
/* @var $ultimosEventos common\models\Evento[] */

use yii\helpers\Html;

// Garante valores padrão caso alguma variável não seja enviada pelo controller
$totalLocais = (int)($totalLocais ?? 0);
$locaisAtivos = (int)($locaisAtivos ?? 0);
$totalUtilizadores = (int)($totalUtilizadores ?? 0);
$capacidadeTotal = (int)($capacidadeTotal ?? 0);
$ultimosLocais = $ultimosLocais ?? [];
$ultimosEventos = $ultimosEventos ?? [];

$this->title = 'Painel de Controlo';
?>
<div class="site-index">
    <div class="row">
        <!-- Total de espaços registados -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3><?= $totalLocais ?></h3>
                    <p>Espaços Registados</p>
                </div>
                <div class="icon">
                    <i class="fa fa-building"></i>
                </div>
                <?= Html::a('Gerir espaços <i class="fa fa-arrow-circle-right"></i>', ['/local/index'], ['class' => 'small-box-footer']) ?>
            </div>
        </div>

        <!-- Espaços ativos no catálogo -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?= $locaisAtivos ?></h3>
                    <p>Espaços Ativos</p>
                </div>
                <div class="icon">
                    <i class="fa fa-check-circle"></i>
                </div>
                <?= Html::a('Ver eventos <i class="fa fa-arrow-circle-right"></i>', ['/evento/index'], ['class' => 'small-box-footer']) ?>
            </div>
        </div>

        <!-- Total de utilizadores registados -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?= $totalUtilizadores ?></h3>
                    <p>Utilizadores Registados</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
                <!-- Mostra ligação de gestão apenas se o utilizador tiver permissão RBAC -->
                <?php if (Yii::$app->user->can('manageUsers')): ?>
                    <?= Html::a('Gerir utilizadores <i class="fa fa-arrow-circle-right"></i>', ['/user/index'], ['class' => 'small-box-footer']) ?>
                <?php else: ?>
                    <span class="small-box-footer">Contas na plataforma</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Soma da capacidade de todos os espaços ativos -->
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-red">
                <div class="inner">
                    <h3><?= number_format($capacidadeTotal, 0, ',', '.') ?></h3>
                    <p>Lotação Total Ativa</p>
                </div>
                <div class="icon">
                    <i class="fa fa-user-plus"></i>
                </div>
                <?= Html::a('Adicionar espaço <i class="fa fa-arrow-circle-right"></i>', ['/local/create'], ['class' => 'small-box-footer']) ?>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <!-- Linha principal do conteúdo -->
    <div class="row">
        <!-- Coluna esquerda: Tabelas de espaços e eventos -->
        <section class="col-lg-8">
            <!-- Tabela 1: Últimos Espaços Adicionados -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <i class="fa fa-building-o"></i>
                    <h3 class="box-title">Últimos Espaços Adicionados</h3>
                    <div class="box-tools pull-right">
                        <?= Html::a('<i class="fa fa-plus"></i> Novo Espaço', ['/local/create'], ['class' => 'btn btn-primary btn-sm']) ?>
                    </div>
                </div>
                <!-- /.box-header -->

                <div class="box-body table-responsive no-padding">
                    <?php if (empty($ultimosLocais)): ?>
                        <div style="padding: 20px;">
                            <p class="text-muted" style="margin: 0;">Ainda não existem espaços registados na plataforma.</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Cidade</th>
                                    <th>Capacidade</th>
                                    <th>Preço Base</th>
                                    <th>Estado</th>
                                    <th class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimosLocais as $local): ?>
                                    <tr>
                                        <td><strong><?= Html::encode($local->nome) ?></strong></td>
                                        <td><?= Html::encode($local->cidade) ?></td>
                                        <td><?= Html::encode((string)$local->capacidade_total) ?> pessoas</td>
                                        <td><?= Yii::$app->formatter->asCurrency($local->preco_aluguer_base, 'EUR') ?></td>
                                        <td>
                                            <?php if ($local->ativo): ?>
                                                <span class="label label-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="label label-default">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <?= Html::a('<i class="fa fa-eye"></i>', ['/local/view', 'id' => $local->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Ver']) ?>
                                            <?= Html::a('<i class="fa fa-pencil"></i>', ['/local/update', 'id' => $local->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Editar']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <!-- /.box-body -->

                <div class="box-footer clearfix">
                    <?= Html::a('Ver todos os espaços', ['/local/index'], ['class' => 'btn btn-sm btn-default pull-right']) ?>
                </div>
                <!-- /.box-footer -->
            </div>
            <!-- /.box espaços -->

            <!-- Tabela 2: Últimos Eventos / Pedidos (por baixo da tabela de espaços) -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <i class="fa fa-calendar"></i>
                    <h3 class="box-title">Últimos Eventos</h3>
                    <div class="box-tools pull-right">
                        <?= Html::a('<i class="fa fa-plus"></i> Novo Evento', ['/evento/create'], ['class' => 'btn btn-primary btn-sm']) ?>
                    </div>
                </div>
                <!-- /.box-header -->

                <div class="box-body table-responsive no-padding">
                    <?php if (empty($ultimosEventos)): ?>
                        <div style="padding: 20px;">
                            <p class="text-muted" style="margin: 0;">Ainda não existem eventos registados na plataforma.</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Evento</th>
                                    <th>Cliente</th>
                                    <th>Espaço</th>
                                    <th>Data</th>
                                    <th>Estado</th>
                                    <th class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimosEventos as $evento): ?>
                                    <tr>
                                        <td><strong><?= Html::encode($evento->titulo ?? ('Evento #' . $evento->id)) ?></strong></td>
                                        <td><?= Html::encode($evento->user->username ?? 'N/D') ?></td>
                                        <td><?= Html::encode($evento->local->nome ?? 'N/D') ?></td>
                                        <td><?= !empty($evento->data_evento) ? Yii::$app->formatter->asDate($evento->data_evento, 'php:d/m/Y') : 'N/D' ?></td>
                                        <td>
                                            <span class="label label-info"><?= Html::encode((string)($evento->estado ?? 'Pendente')) ?></span>
                                        </td>
                                        <td class="text-right">
                                            <?= Html::a('<i class="fa fa-eye"></i>', ['/evento/view', 'id' => $evento->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Ver']) ?>
                                            <?= Html::a('<i class="fa fa-pencil"></i>', ['/evento/update', 'id' => $evento->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Editar']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <!-- /.box-body -->

                <div class="box-footer clearfix">
                    <?= Html::a('Ver todos os eventos', ['/evento/index'], ['class' => 'btn btn-sm btn-default pull-right']) ?>
                </div>
                <!-- /.box-footer -->
            </div>
            <!-- /.box eventos -->
        </section>
        <!-- /.col-lg-8 -->

        <!-- Coluna direita: Atalhos e widget de data -->
        <section class="col-lg-4">
            <!-- Caixa de acesso rápido -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <i class="fa fa-bolt"></i>
                    <h3 class="box-title">Acesso Rápido</h3>
                </div>
                <div class="box-body">
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?= Html::a(
                            '<i class="fa fa-plus-circle"></i> Registar Novo Espaço',
                            ['/local/create'],
                            ['class' => 'btn btn-primary btn-block text-left']
                        ) ?>
                        <?= Html::a(
                            '<i class="fa fa-list"></i> Listar Todos os Espaços',
                            ['/local/index'],
                            ['class' => 'btn btn-default btn-block text-left']
                        ) ?>
                        <?php if (Yii::$app->user->can('manageEvents')): ?>
                            <?= Html::a(
                                '<i class="fa fa-calendar"></i> Gestão de Eventos',
                                ['/evento/index'],
                                ['class' => 'btn btn-default btn-block text-left']
                            ) ?>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->can('manageUsers')): ?>
                            <?= Html::a(
                                '<i class="fa fa-users"></i> Gestão de Utilizadores',
                                ['/user/index'],
                                ['class' => 'btn btn-default btn-block text-left']
                            ) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- /.box -->

            <!-- Caixa de data atual -->
            <div class="box box-solid bg-green-gradient">
                <div class="box-header">
                    <i class="fa fa-calendar"></i>
                    <h3 class="box-title">Data Atual</h3>
                </div>
                <div class="box-body" style="padding: 20px; text-align: center;">
                    <h4 style="margin-top: 0;"><?= date('d/m/Y') ?></h4>
                    <p style="margin-bottom: 0; opacity: 0.9;">Administração EventLink</p>
                </div>
            </div>
            <!-- /.box -->
        </section>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

</div>