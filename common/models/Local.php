<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "locais".
 *
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string|null $foto_capa_url
 * @property string $morada
 * @property string $cidade
 * @property string|null $codigo_postal
 * @property int $capacidade_total
 * @property float $preco_aluguer_base
 * @property int $ativo
 * @property string|null $criado_em
 * @property string|null $atualizado_em
 *
 * @property Evento[] $eventos
 * @property LocalFoto[] $localFotos
 */
class Local extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%locais}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['descricao', 'foto_capa_url', 'codigo_postal'], 'default', 'value' => null],
            [['capacidade_total'], 'default', 'value' => 0],
            [['preco_aluguer_base'], 'default', 'value' => 0.00],
            [['ativo'], 'default', 'value' => 1],
            [['nome', 'morada', 'cidade', 'preco_aluguer_base'], 'required'],
            [['descricao', 'morada'], 'string'],
            [['capacidade_total', 'ativo'], 'integer'],
            [['preco_aluguer_base'], 'number'],
            [['criado_em', 'atualizado_em'], 'safe'],
            [['nome'], 'string', 'max' => 255],
            [['foto_capa_url'], 'string', 'max' => 500],
            [['cidade'], 'string', 'max' => 100],
            [['codigo_postal'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'descricao' => 'Descrição',
            'foto_capa_url' => 'Foto de Capa',
            'morada' => 'Morada',
            'cidade' => 'Cidade',
            'codigo_postal' => 'Código Postal',
            'capacidade_total' => 'Capacidade Total',
            'preco_aluguer_base' => 'Preço de Aluguer Base',
            'ativo' => 'Ativo',
            'criado_em' => 'Criado Em',
            'atualizado_em' => 'Atualizado Em',
        ];
    }

    /**
     * Gets query for [[Eventos]].
     *
     * @return ActiveQuery
     */
    public function getEventos(): ActiveQuery
    {
        return $this->hasMany(Evento::class, ['local_id' => 'id']);
    }

    /**
     * Gets query for [[LocalFotos]].
     *
     * @return ActiveQuery
     */
    public function getLocalFotos(): ActiveQuery
    {
        return $this->hasMany(LocalFoto::class, ['local_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $preco = number_format((float) $this->preco_aluguer_base, 2, ',', '.');
            $msg = "Foi criado um novo local: \"{$this->nome}\", em {$this->cidade} (morada: {$this->morada}, capacidade: {$this->capacidade_total}, preco base: {$preco} euros).";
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
        $msg = "O local \"{$this->nome}\" (ID {$this->id}) foi atualizado — {$detalhes}.";
        $this->FazPublishNoMosquitto('UPDATE', $msg);
    }

    public function afterDelete()
    {
        parent::afterDelete();

        $msg = "Foi eliminado o local \"{$this->nome}\", em {$this->cidade} (ID {$this->id}).";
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