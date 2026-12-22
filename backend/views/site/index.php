<?php

declare(strict_types=1);

use common\models\Evento;
use yii\helpers\Html;

$totalLocais = (int)($totalLocais ?? 0);
$totalEventos = (int)($totalEventos ?? 0);
$totalUtilizadores = (int)($totalUtilizadores ?? 0);
$capacidadeTotal = (int)($capacidadeTotal ?? 0);
$ultimosLocais = $ultimosLocais ?? [];
$ultimosEventos = $ultimosEventos ?? [];
$ultimosTiposEvento = $ultimosTiposEvento ?? [];

$pedidosPendentes = Evento::find()
    ->with(['cliente', 'local', 'tipoEvento'])
    ->where(['estado' => Evento::ESTADO_RASCUNHO])
    ->orderBy(['criado_em' => SORT_ASC])
    ->all();

$this->title = 'Painel de Controlo';
?>
<div class="site-index">
    <div class="row">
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

        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?= $totalEventos ?></h3>
                    <p>Eventos Totais</p>
                </div>
                <div class="icon">
                    <i class="fa fa-calendar"></i>
                </div>
                <?= Html::a('Ver eventos <i class="fa fa-arrow-circle-right"></i>', ['/evento/index'], ['class' => 'small-box-footer']) ?>
            </div>
        </div>

        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?= $totalUtilizadores ?></h3>
                    <p>Utilizadores Registados</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
                <?php if (Yii::$app->user->can('manageUsers')): ?>
                    <?= Html::a('Gerir utilizadores <i class="fa fa-arrow-circle-right"></i>', ['/user/index'], ['class' => 'small-box-footer']) ?>
                <?php else: ?>
                    <span class="small-box-footer">Contas na plataforma</span>
                <?php endif; ?>
            </div>
        </div>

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

    <div class="row">
        <section class="col-lg-8">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <i class="fa fa-clock-o"></i>
                    <h3 class="box-title">
                        Pedidos de Reserva Pendentes
                        <span class="label label-warning" style="margin-left: 8px;"><?= count($pedidosPendentes) ?></span>
                    </h3>
                </div>

                <div class="box-body table-responsive no-padding">
                    <?php if (empty($pedidosPendentes)): ?>
                        <div style="padding: 20px;">
                            <p class="text-muted text-center" style="margin: 0;">Não existem pedidos de reserva pendentes de aprovação.</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Evento</th>
                                    <th>Cliente</th>
                                    <th>Espaço</th>
                                    <th>Data</th>
                                    <th>Convidados</th>
                                    <th class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidosPendentes as $pedido): ?>
                                    <tr>
                                        <td><strong><?= Html::encode($pedido->titulo ?? ('Evento #' . $pedido->id)) ?></strong></td>
                                        <td><?= Html::encode($pedido->cliente->username ?? 'N/D') ?></td>
                                        <td><?= Html::encode($pedido->local->nome ?? 'N/D') ?></td>
                                        <td><?= !empty($pedido->data_inicio) ? Yii::$app->formatter->asDate($pedido->data_inicio, 'php:d/m/Y') : 'N/D' ?></td>
                                        <td><?= (int) $pedido->num_estimado_pessoas ?> pessoas</td>
                                        <td class="text-right" style="white-space: nowrap;">
                                            <?= Html::a('<i class="fa fa-eye"></i>', ['/evento/view', 'id' => $pedido->id], [
                                                'class' => 'btn btn-default btn-xs',
                                                'title' => 'Ver detalhes',
                                            ]) ?>
                                            <?= Html::a('<i class="fa fa-check"></i> Aprovar', ['/evento/aprovar', 'id' => $pedido->id], [
                                                'class' => 'btn btn-success btn-xs',
                                                'data' => [
                                                    'confirm' => 'Aprovar este pedido? Outros pedidos pendentes para o mesmo espaço e dia serão recusados automaticamente.',
                                                    'method' => 'post',
                                                ],
                                            ]) ?>
                                            <?= Html::a('<i class="fa fa-times"></i> Recusar', ['/evento/recusar', 'id' => $pedido->id], [
                                                'class' => 'btn btn-danger btn-xs',
                                                'data' => [
                                                    'confirm' => 'Tem a certeza que pretende recusar este pedido?',
                                                    'method' => 'post',
                                                ],
                                            ]) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div class="box-footer clearfix">
                    <?= Html::a('Ver todos os pedidos de eventos', ['/evento/index', 'EventoSearch[estado]' => Evento::ESTADO_RASCUNHO], ['class' => 'btn btn-sm btn-default pull-right']) ?>
                </div>
            </div>

            <div class="box box-success">
                <div class="box-header with-border">
                    <i class="fa fa-calendar"></i>
                    <h3 class="box-title">Últimos Eventos</h3>
                </div>

                <div class="box-body table-responsive no-padding">
                    <?php if (empty($ultimosEventos)): ?>
                        <div style="padding: 20px;">
                            <p class="text-muted text-center" style="margin: 0;">Ainda não existem eventos registados na plataforma.</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Cliente</th>
                                    <th>Espaço</th>
                                    <th>Data</th>
                                    <th>Estado</th>
                                    <th class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimosEventos as $evento): ?>
                                    <?php
                                    $labelClass = match ($evento->estado) {
                                        Evento::ESTADO_RASCUNHO => 'label-warning',
                                        Evento::ESTADO_AGENDADO => 'label-success',
                                        Evento::ESTADO_EM_EXECUCAO => 'label-info',
                                        Evento::ESTADO_CONCLUIDO => 'label-default',
                                        Evento::ESTADO_CANCELADO => 'label-danger',
                                        Evento::ESTADO_RECUSADO => 'label-danger',
                                        default => 'label-primary',
                                    };
                                    ?>
                                    <tr>
                                        <td><strong><?= Html::encode($evento->titulo ?? ('Evento #' . $evento->id)) ?></strong></td>
                                        <td><?= Html::encode($evento->cliente->username ?? 'N/D') ?></td>
                                        <td><?= Html::encode($evento->local->nome ?? 'N/D') ?></td>
                                        <td><?= !empty($evento->data_inicio) ? Yii::$app->formatter->asDate($evento->data_inicio, 'php:d/m/Y') : 'N/D' ?></td>
                                        <td>
                                            <span class="label <?= $labelClass ?>">
                                                <?= Html::encode($evento->displayEstado()) ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <?= Html::a('<i class="fa fa-eye"></i>', ['/evento/view', 'id' => $evento->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Ver']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div class="box-footer clearfix">
                    <?= Html::a('Ver todos os eventos', ['/evento/index'], ['class' => 'btn btn-sm btn-default pull-right']) ?>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border">
                    <i class="fa fa-building-o"></i>
                    <h3 class="box-title">Últimos Espaços Adicionados</h3>
                    <div class="box-tools pull-right">
                        <?= Html::a('<i class="fa fa-plus"></i> Novo Espaço', ['/local/create'], ['class' => 'btn btn-primary btn-sm']) ?>
                    </div>
                </div>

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
                                                <span class="label label-success">Disponível</span>
                                            <?php else: ?>
                                                <span class="label label-danger">Indisponível</span>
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

                <div class="box-footer clearfix">
                    <?= Html::a('Ver todos os espaços', ['/local/index'], ['class' => 'btn btn-sm btn-default pull-right']) ?>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border">
                    <i class="fa fa-tags"></i>
                    <h3 class="box-title">Últimos Tipos de Evento</h3>
                    <div class="box-tools pull-right">
                        <?= Html::a('<i class="fa fa-plus"></i> Novo Tipo', ['/tipo-evento/create'], ['class' => 'btn btn-primary btn-sm']) ?>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    <?php if (empty($ultimosTiposEvento)): ?>
                        <div style="padding: 20px;">
                            <p class="text-muted" style="margin: 0;">Ainda não existem tipos de evento registados na plataforma.</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Descrição</th>
                                    <th class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimosTiposEvento as $tipo): ?>
                                    <tr>
                                        <td><?= (int) $tipo->id ?></td>
                                        <td><strong><?= Html::encode($tipo->nome) ?></strong></td>
                                        <td><?= Html::encode($tipo->descricao ?? '—') ?></td>
                                        <td class="text-right">
                                            <?= Html::a('<i class="fa fa-eye"></i>', ['/tipo-evento/view', 'id' => $tipo->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Ver']) ?>
                                            <?= Html::a('<i class="fa fa-pencil"></i>', ['/tipo-evento/update', 'id' => $tipo->id], ['class' => 'btn btn-default btn-xs', 'title' => 'Editar']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div class="box-footer clearfix">
                    <?= Html::a('Ver todos os tipos de evento', ['/tipo-evento/index'], ['class' => 'btn btn-sm btn-default pull-right']) ?>
                </div>
            </div>
        </section>
    </div>
</div>
