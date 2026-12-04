<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "evento_produtos".
 *
 * @property int $id
 * @property int $evento_id
 * @property int $produto_id
 *
 * @property Evento $evento
 * @property Produto $produto
 */
class EventoProduto extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%evento_produtos}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['evento_id', 'produto_id'], 'required'],
            [['evento_id', 'produto_id'], 'integer'],
            [['evento_id', 'produto_id'], 'unique', 'targetAttribute' => ['evento_id', 'produto_id']],
            [['evento_id'], 'exist', 'skipOnError' => true, 'targetClass' => Evento::class, 'targetAttribute' => ['evento_id' => 'id']],
            [['produto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Produto::class, 'targetAttribute' => ['produto_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'evento_id' => 'Evento ID',
            'produto_id' => 'Produto ID',
        ];
    }

    /**
     * Gets query for [[Evento]].
     */
    public function getEvento(): ActiveQuery
    {
        return $this->hasOne(Evento::class, ['id' => 'evento_id']);
    }

    /**
     * Gets query for [[Produto]].
     */
    public function getProduto(): ActiveQuery
    {
        return $this->hasOne(Produto::class, ['id' => 'produto_id']);
    }
}
