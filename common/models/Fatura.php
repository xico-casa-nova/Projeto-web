<?php

namespace common\models;

use RuntimeException;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Fatura extends ActiveRecord
{
    public const ESTADO_PENDENTE = 'pendente';
    public const ESTADO_PAGA = 'paga';
    public const ESTADO_VENCIDA = 'vencida';
    public const ESTADO_ANULADA = 'anulada';

    public static function tableName(): string
    {
        return '{{%faturas}}';
    }

    public function rules(): array
    {
        return [
            [['estado'], 'default', 'value' => self::ESTADO_PENDENTE],
            [['valor_total'], 'default', 'value' => 0.00],
            [['evento_id', 'cliente_id', 'data_vencimento'], 'required'],
            [['evento_id', 'cliente_id'], 'integer'],
            [['estado'], 'string'],
            [['valor_liquido', 'valor_iva', 'valor_total'], 'number'],
            [['data_emissao', 'data_vencimento'], 'safe'],
            ['estado', 'in', 'range' => array_keys(self::optsEstado())],
            [['cliente_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['cliente_id' => 'id']],
            [['evento_id'], 'exist', 'skipOnError' => true, 'targetClass' => Evento::class, 'targetAttribute' => ['evento_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'evento_id' => 'Evento',
            'cliente_id' => 'Cliente',
            'estado' => 'Estado',
            'valor_liquido' => 'Valor Líquido',
            'valor_iva' => 'Valor IVA',
            'valor_total' => 'Valor Total',
            'data_emissao' => 'Data de Emissão',
            'data_vencimento' => 'Data de Vencimento',
        ];
    }

    public function getCliente(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'cliente_id']);
    }

    public function getEvento(): ActiveQuery
    {
        return $this->hasOne(Evento::class, ['id' => 'evento_id']);
    }

    public function getFaturaLinhas(): ActiveQuery
    {
        return $this->hasMany(FaturaLinha::class, ['fatura_id' => 'id']);
    }

    public static function optsEstado(): array
    {
        return [
            self::ESTADO_PENDENTE => 'Pendente',
            self::ESTADO_PAGA => 'Paga',
            self::ESTADO_VENCIDA => 'Vencida',
            self::ESTADO_ANULADA => 'Anulada',
        ];
    }

    public function displayEstado(): string
    {
        return self::optsEstado()[$this->estado] ?? $this->estado;
    }

    public function isEstadoPendente(): bool
    {
        return $this->estado === self::ESTADO_PENDENTE;
    }

    public function setEstadoToPendente(): void
    {
        $this->estado = self::ESTADO_PENDENTE;
    }

    public function isEstadoPaga(): bool
    {
        return $this->estado === self::ESTADO_PAGA;
    }

    public function setEstadoToPaga(): void
    {
        $this->estado = self::ESTADO_PAGA;
    }

    public function isEstadoVencida(): bool
    {
        return $this->estado === self::ESTADO_VENCIDA;
    }

    public function setEstadoToVencida(): void
    {
        $this->estado = self::ESTADO_VENCIDA;
    }

    public function isEstadoAnulada(): bool
    {
        return $this->estado === self::ESTADO_ANULADA;
    }

    public function setEstadoToAnulada(): void
    {
        $this->estado = self::ESTADO_ANULADA;
    }

    public static function gerarAPartirDeEvento(Evento $evento, float $percentualIva = 23.00): self
    {
        if (!$evento->isEstadoAgendado()) {
            throw new RuntimeException('Apenas eventos aprovados (agendados) podem gerar fatura.');
        }

        $faturaExistente = self::find()
            ->where(['evento_id' => $evento->id])
            ->andWhere(['!=', 'estado', self::ESTADO_ANULADA])
            ->one();

        if ($faturaExistente !== null) {
            throw new RuntimeException('Este evento já possui uma fatura emitida.');
        }

        $estimativa = $evento->calcularEstimativa();
        $convidados = max(0, (int) $evento->num_estimado_pessoas);
        $linhasData = [];

        if ($estimativa['preco_espaco'] > 0) {
            $nomeLocal = $evento->local->nome ?? 'Espaço';
            $linhasData[] = [
                'produto_id' => null,
                'descricao' => 'Aluguer base do espaço: ' . $nomeLocal,
                'valor_pago' => $estimativa['preco_espaco'],
            ];
        }

        if ($estimativa['total_pessoas'] > 0) {
            $nomeTipo = $evento->tipoEvento->nome ?? 'Evento';
            $linhasData[] = [
                'produto_id' => null,
                'descricao' => sprintf('Convidados (%s) — %d pessoas', $nomeTipo, $convidados),
                'valor_pago' => $estimativa['total_pessoas'],
            ];
        }

        foreach ($evento->eventoProdutos as $ep) {
            $produto = $ep->produto;
            if ($produto === null) {
                continue;
            }
            $preco = (float) $produto->preco;
            $valorLinha = $produto->tipo_cobranca === Produto::TIPO_COBRANCA_POR_PESSOA
                ? round($preco * ($convidados > 0 ? $convidados : 1), 2)
                : round($preco, 2);

            if ($valorLinha > 0) {
                $linhasData[] = [
                    'produto_id' => $produto->id,
                    'descricao' => 'Serviço extra: ' . $produto->nome,
                    'valor_pago' => $valorLinha,
                ];
            }
        }

        if ($estimativa['taxa_organizacao'] > 0) {
            $linhasData[] = [
                'produto_id' => null,
                'descricao' => 'Taxa fixa de organização',
                'valor_pago' => $estimativa['taxa_organizacao'],
            ];
        }

        if ($estimativa['taxa_plataforma'] > 0) {
            $percentualPlataforma = (float) ($evento->taxa_plataforma_percentual ?? 5.0);
            $linhasData[] = [
                'produto_id' => null,
                'descricao' => sprintf('Taxa de plataforma (%.2f%%)', $percentualPlataforma),
                'valor_pago' => $estimativa['taxa_plataforma'],
            ];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $fatura = new self();
            $fatura->evento_id = $evento->id;
            $fatura->cliente_id = $evento->cliente_id;
            $fatura->estado = self::ESTADO_PENDENTE;
            $fatura->data_vencimento = date('Y-m-d', strtotime('+15 days'));
            $fatura->valor_liquido = 0.00;
            $fatura->valor_iva = 0.00;
            $fatura->valor_total = 0.00;

            if (!$fatura->save()) {
                throw new RuntimeException('Não foi possível criar a fatura.');
            }

            $totalLiquido = 0.0;
            $totalIva = 0.0;

            foreach ($linhasData as $item) {
                $valorLiquidoLinha = round((float) $item['valor_pago'], 2);
                $valorIvaLinha = round($valorLiquidoLinha * ($percentualIva / 100), 2);

                $linha = new FaturaLinha();
                $linha->fatura_id = $fatura->id;
                $linha->produto_id = $item['produto_id'];
                $linha->descricao = mb_substr($item['descricao'], 0, 255);
                $linha->valor_pago = $valorLiquidoLinha;
                $linha->percentual_iva = $percentualIva;
                $linha->valor_iva = $valorIvaLinha;

                if (!$linha->save()) {
                    throw new RuntimeException('Não foi possível guardar uma linha da fatura.');
                }

                $totalLiquido += $valorLiquidoLinha;
                $totalIva += $valorIvaLinha;
            }

            $fatura->valor_liquido = round($totalLiquido, 2);
            $fatura->valor_iva = round($totalIva, 2);
            $fatura->valor_total = round($totalLiquido + $totalIva, 2);

            if (!$fatura->save(false)) {
                throw new RuntimeException('Não foi possível atualizar os totais da fatura.');
            }

            $transaction->commit();
            return $fatura;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }
}
