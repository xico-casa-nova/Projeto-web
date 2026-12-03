<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%evento_produtos}}`.
 */
class m261203_112925_create_evento_produtos_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%evento_produtos}}', [
            'id' => $this->primaryKey(),
            'evento_id' => $this->integer()->notNull(),
            'produto_id' => $this->integer()->notNull(),
        ], $tableOptions);

        // Índice único para evitar produtos duplicados no mesmo evento
        $this->createIndex(
            'uk_evento_produto',
            '{{%evento_produtos}}',
            ['evento_id', 'produto_id'],
            true
        );

        // Chave estrangeira para eventos
        $this->addForeignKey(
            'fk_evento_produtos_evento',
            '{{%evento_produtos}}',
            'evento_id',
            '{{%eventos}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Chave estrangeira para produtos
        $this->addForeignKey(
            'fk_evento_produtos_produto',
            '{{%evento_produtos}}',
            'produto_id',
            '{{%produtos}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_evento_produtos_produto', '{{%evento_produtos}}');
        $this->dropForeignKey('fk_evento_produtos_evento', '{{%evento_produtos}}');
        $this->dropIndex('uk_evento_produto', '{{%evento_produtos}}');
        $this->dropTable('{{%evento_produtos}}');
    }
}