<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "evento_produtos".
 *
 * @property int $id
 * @property int $evento_id
 * @property int $produto_id
 * @property int $quantidade
 * @property float $preco_unitario
 * @property float $subtotal
 * @property string|null $observacoes
 * @property string|null $criado_em
 *
 * @property Eventos $evento
 * @property Produtos $produto
 */
class EventoProduto extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'evento_produtos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['observacoes'], 'default', 'value' => null],
            [['quantidade'], 'default', 'value' => 1],
            [['subtotal'], 'default', 'value' => 0.00],
            [['evento_id', 'produto_id'], 'required'],
            [['evento_id', 'produto_id', 'quantidade'], 'integer'],
            [['preco_unitario', 'subtotal'], 'number'],
            [['criado_em'], 'safe'],
            [['observacoes'], 'string', 'max' => 255],
            [['evento_id', 'produto_id'], 'unique', 'targetAttribute' => ['evento_id', 'produto_id']],
            [['evento_id'], 'exist', 'skipOnError' => true, 'targetClass' => Eventos::class, 'targetAttribute' => ['evento_id' => 'id']],
            [['produto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Produtos::class, 'targetAttribute' => ['produto_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'evento_id' => 'Evento ID',
            'produto_id' => 'Produto ID',
            'quantidade' => 'Quantidade',
            'preco_unitario' => 'Preco Unitario',
            'subtotal' => 'Subtotal',
            'observacoes' => 'Observacoes',
            'criado_em' => 'Criado Em',
        ];
    }

    /**
     * Gets query for [[Evento]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEvento()
    {
        return $this->hasOne(Eventos::class, ['id' => 'evento_id']);
    }

    /**
     * Gets query for [[Produto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduto()
    {
        return $this->hasOne(Produtos::class, ['id' => 'produto_id']);
    }

}
