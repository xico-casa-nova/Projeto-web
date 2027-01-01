<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Evento extends ActiveRecord
{
    public const ESTADO_RASCUNHO = 'pendente';
    public const ESTADO_AGENDADO = 'agendado';
    public const ESTADO_EM_EXECUCAO = 'em_execucao';
    public const ESTADO_CONCLUIDO = 'concluido';
    public const ESTADO_CANCELADO = 'cancelado';
    public const ESTADO_RECUSADO = 'recusado';

    public static function tableName(): string
    {
        return '{{%eventos}}';
    }

    public function rules(): array
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['num_estimado_pessoas'], 'default', 'value' => 0],
            [['estado'], 'default', 'value' => self::ESTADO_RASCUNHO],
            [['taxa_fixa_organizacao'], 'default', 'value' => 100.00],
            [['taxa_plataforma_percentual'], 'default', 'value' => 5.00],
            [['cliente_id', 'local_id', 'tipo_evento_id', 'titulo', 'data_inicio', 'data_fim'], 'required'],
            [['cliente_id', 'local_id', 'tipo_evento_id', 'num_estimado_pessoas'], 'integer'],
            [['descricao', 'estado'], 'string'],
            [['data_inicio', 'data_fim', 'criado_em', 'atualizado_em'], 'safe'],
            [['taxa_fixa_organizacao', 'taxa_plataforma_percentual'], 'number'],
            [['titulo'], 'string', 'max' => 255],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['cliente_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['cliente_id' => 'id']],
            [['local_id'], 'exist', 'skipOnError' => true, 'targetClass' => Local::class, 'targetAttribute' => ['local_id' => 'id']],
            [['tipo_evento_id'], 'exist', 'skipOnError' => true, 'targetClass' => TipoEvento::class, 'targetAttribute' => ['tipo_evento_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'cliente_id' => 'Cliente ID',
            'local_id' => 'Local ID',
            'tipo_evento_id' => 'Tipo Evento ID',
            'titulo' => 'Título',
            'descricao' => 'Descrição',
            'num_estimado_pessoas' => 'Nº Estimado de Pessoas',
            'data_inicio' => 'Data de Início',
            'data_fim' => 'Data de Fim',
            'estado' => 'Estado',
            'taxa_fixa_organizacao' => 'Taxa Fixa Organização',
            'taxa_plataforma_percentual' => 'Taxa Plataforma (%)',
            'criado_em' => 'Criado Em',
            'atualizado_em' => 'Atualizado Em',
        ];
    }

    public function getCliente(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'cliente_id']);
    }

    public function getEventoProdutos(): ActiveQuery
    {
        return $this->hasMany(EventoProduto::class, ['evento_id' => 'id']);
    }

    public function getFaturas(): ActiveQuery
    {
        return $this->hasMany(Fatura::class, ['evento_id' => 'id']);
    }

    public function getLocal(): ActiveQuery
    {
        return $this->hasOne(Local::class, ['id' => 'local_id']);
    }

    public function getProdutos(): ActiveQuery
    {
        return $this->hasMany(Produto::class, ['id' => 'produto_id'])
            ->viaTable('{{%evento_produtos}}', ['evento_id' => 'id']);
    }

    public function getTipoEvento(): ActiveQuery
    {
        return $this->hasOne(TipoEvento::class, ['id' => 'tipo_evento_id']);
    }

    public function fields(): array
    {
        $fields = parent::fields();
        $fields['produtos'] = function (self $model) {
            return $model->produtos;
        };
        return $fields;
    }

    public static function optsEstado(): array
    {
        return [
            self::ESTADO_RASCUNHO => 'Pendente',
            self::ESTADO_AGENDADO => 'Agendado',
            self::ESTADO_EM_EXECUCAO => 'Em Execução',
            self::ESTADO_CONCLUIDO => 'Concluído',
            self::ESTADO_CANCELADO => 'Cancelado',
            self::ESTADO_RECUSADO => 'Recusado',
        ];
    }

    public function displayEstado(): string
    {
        return self::optsEstado()[$this->estado] ?? $this->estado;
    }

    public function isEstadoRascunho(): bool
    {
        return $this->estado === self::ESTADO_RASCUNHO;
    }

    public function setEstadoToRascunho(): void
    {
        $this->estado = self::ESTADO_RASCUNHO;
    }

    public function isEstadoAgendado(): bool
    {
        return $this->estado === self::ESTADO_AGENDADO;
    }

    public function setEstadoToAgendado(): void
    {
        $this->estado = self::ESTADO_AGENDADO;
    }

    public function isEstadoEmexecucao(): bool
    {
        return $this->estado === self::ESTADO_EM_EXECUCAO;
    }

    public function setEstadoToEmexecucao(): void
    {
        $this->estado = self::ESTADO_EM_EXECUCAO;
    }

    public function isEstadoConcluido(): bool
    {
        return $this->estado === self::ESTADO_CONCLUIDO;
    }

    public function setEstadoToConcluido(): void
    {
        $this->estado = self::ESTADO_CONCLUIDO;
    }

    public function isEstadoCancelado(): bool
    {
        return $this->estado === self::ESTADO_CANCELADO;
    }

    public function setEstadoToCancelado(): void
    {
        $this->estado = self::ESTADO_CANCELADO;
    }

    public function isEstadoRecusado(): bool
    {
        return $this->estado === self::ESTADO_RECUSADO;
    }

    public function setEstadoToRecusado(): void
    {
        $this->estado = self::ESTADO_RECUSADO;
    }

    public function calcularEstimativa(): array
    {
        $precoEspaco = (float) ($this->local->preco_aluguer_base ?? 0.0);
        $convidados = max(0, (int) $this->num_estimado_pessoas);
        $precoBasePessoa = (float) ($this->tipoEvento->preco_base_pessoa ?? 0.0);
        $totalPessoas = round($precoBasePessoa * $convidados, 2);
        $totalServicos = 0.0;

        foreach ($this->eventoProdutos as $ep) {
            $produto = $ep->produto;
            if ($produto === null) {
                continue;
            }
            $preco = (float) $produto->preco;
            if ($produto->tipo_cobranca === Produto::TIPO_COBRANCA_POR_PESSOA) {
                $totalServicos += $preco * ($convidados > 0 ? $convidados : 1);
            } else {
                $totalServicos += $preco;
            }
        }

        $taxaOrganizacao = (float) ($this->taxa_fixa_organizacao ?? 100.0);
        $percentualPlataforma = (float) ($this->taxa_plataforma_percentual ?? 5.0);
        $subtotal = $precoEspaco + $totalPessoas + $totalServicos + $taxaOrganizacao;
        $taxaPlataforma = round($subtotal * ($percentualPlataforma / 100), 2);
        $total = round($subtotal + $taxaPlataforma, 2);

        return [
            'preco_espaco' => round($precoEspaco, 2),
            'preco_base_pessoa' => round($precoBasePessoa, 2),
            'total_pessoas' => $totalPessoas,
            'total_servicos' => round($totalServicos, 2),
            'taxa_organizacao' => round($taxaOrganizacao, 2),
            'taxa_plataforma' => $taxaPlataforma,
            'total' => $total,
        ];
    }

    public static function calcularOrcamentos(int $localId, int $numConvidados, array $servicosIds = [], int $tipoEventoId = 0): array
    {
        $local = Local::findOne(['id' => $localId, 'ativo' => 1]);
        $tipoEvento = $tipoEventoId > 0 ? TipoEvento::findOne($tipoEventoId) : null;
        $precoEspaco = (float) ($local->preco_aluguer_base ?? 0.0);
        $convidados = max(0, $numConvidados);
        $precoBasePessoa = (float) ($tipoEvento->preco_base_pessoa ?? 0.0);
        $totalPessoas = round($precoBasePessoa * $convidados, 2);
        $totalServicos = 0.0;

        $ids = array_values(array_filter(array_map('intval', $servicosIds), static fn(int $id): bool => $id > 0));
        if (!empty($ids)) {
            $produtos = Produto::find()
                ->where(['id' => $ids, 'ativo' => 1])
                ->all();

            foreach ($produtos as $produto) {
                $preco = (float) $produto->preco;
                if ($produto->tipo_cobranca === Produto::TIPO_COBRANCA_POR_PESSOA) {
                    $totalServicos += $preco * ($convidados > 0 ? $convidados : 1);
                } else {
                    $totalServicos += $preco;
                }
            }
        }

        $taxaOrganizacao = 100.0;
        $percentualPlataforma = 5.0;
        $subtotal = $precoEspaco + $totalPessoas + $totalServicos + $taxaOrganizacao;
        $taxaPlataforma = round($subtotal * ($percentualPlataforma / 100), 2);
        $total = round($subtotal + $taxaPlataforma, 2);

        return [
            'preco_espaco' => round($precoEspaco, 2),
            'preco_base_pessoa' => round($precoBasePessoa, 2),
            'total_pessoas' => $totalPessoas,
            'total_servicos' => round($totalServicos, 2),
            'taxa_organizacao' => round($taxaOrganizacao, 2),
            'taxa_plataforma' => $taxaPlataforma,
            'total' => $total,
        ];
    }

    public static function atualizarEstadosConcluidos(): int
    {
        return self::updateAll(
            ['estado' => self::ESTADO_CONCLUIDO],
            [
                'and',
                ['estado' => self::ESTADO_AGENDADO],
                ['<', 'data_fim', date('Y-m-d H:i:s')],
            ]
        );
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $nomeLocal = $this->local->nome ?? "ID {$this->local_id}";
            $estadoLabel = $this->displayEstado();
            $msg = "Foi criado um novo evento: \"{$this->titulo}\", em \"{$nomeLocal}\" (de {$this->data_inicio} até {$this->data_fim}, {$this->num_estimado_pessoas} pessoas, estado: {$estadoLabel}).";
            $this->FazPublishNoMosquitto('INSERT', $msg);
            return;
        }

        unset($changedAttributes['atualizado_em']);
        $alteracoes = [];

        foreach ($changedAttributes as $campo => $valorAntigo) {
            $valorNovo = $this->$campo;
            if ($valorAntigo != $valorNovo) {
                $label = $this->getAttributeLabel($campo);
                $de = ($valorAntigo === null || $valorAntigo === '') ? 'vazio' : $valorAntigo;
                $para = ($valorNovo === null || $valorNovo === '') ? 'vazio' : $valorNovo;
                $alteracoes[] = "{$label}: \"{$de}\" -> \"{$para}\"";
            }
        }

        if (empty($alteracoes)) {
            return;
        }

        $detalhes = implode('; ', $alteracoes);
        $msg = "O evento \"{$this->titulo}\" (ID {$this->id}) foi atualizado — {$detalhes}.";
        $this->FazPublishNoMosquitto('UPDATE', $msg);
    }

    public function afterDelete()
    {
        parent::afterDelete();

        $nomeLocal = $this->local->nome ?? "ID {$this->local_id}";
        $msg = "Foi eliminado o evento \"{$this->titulo}\", em \"{$nomeLocal}\" (ID {$this->id}).";
        $this->FazPublishNoMosquitto('DELETE', $msg);
    }

    public function FazPublishNoMosquitto($canal, $msg)
    {
        $server = Yii::$app->params['mqtt.host'] ?? '127.0.0.1';
        $port = (int) (Yii::$app->params['mqtt.port'] ?? 1883);
        $username = Yii::$app->params['mqtt.username'] ?? '';
        $password = Yii::$app->params['mqtt.password'] ?? '';
        $client_id = 'evl-' . uniqid();

        $phpMqttPath = dirname(__DIR__, 2) . '/mosquitto/phpMQTT.php';
        if (!file_exists($phpMqttPath)) {
            Yii::warning("Ficheiro phpMQTT.php não encontrado em: {$phpMqttPath}", __METHOD__);
            return;
        }

        require_once $phpMqttPath;

        try {
            $mqtt = new \backend\mosquitto\phpMQTT($server, $port, $client_id);

            if ($mqtt->connect(true, null, $username, $password)) {
                $mqtt->publish($canal, $msg, 0);
                $mqtt->close();
            } else {
                Yii::warning("MQTT timeout ao ligar a {$server}:{$port}", __METHOD__);
            }
        } catch (\Throwable $e) {
            Yii::warning('Erro ao publicar no MQTT: ' . $e->getMessage(), __METHOD__);
        }
    }
}
//mosquitto_sub -h 127.0.0.1 -t "INSERT" -t "UPDATE" -t "DELETE" -v