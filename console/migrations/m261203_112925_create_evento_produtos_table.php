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

        // 1. Criar tabela associativa evento_produtos
        $this->createTable('{{%evento_produtos}}', [
            'id' => $this->primaryKey(),
            'evento_id' => $this->integer()->notNull(),
            'produto_id' => $this->integer()->notNull(),
            'quantidade' => $this->integer()->notNull()->defaultValue(1),
            'preco_unitario' => $this->decimal(10, 2)->notNull()->defaultValue(0.00),
            'subtotal' => $this->decimal(12, 2)->notNull()->defaultValue(0.00),
            'observacoes' => $this->string(255)->null(),
            'criado_em' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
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

        // 2. Adicionar quantidade e preco_unitario em fatura_linhas
        $this->addColumn('{{%fatura_linhas}}', 'quantidade', $this->integer()->notNull()->defaultValue(1)->after('descricao'));
        $this->addColumn('{{%fatura_linhas}}', 'preco_unitario', $this->decimal(10, 2)->notNull()->defaultValue(0.00)->after('quantidade'));
    }

    public function safeDown()
    {
        // Reverter alterações em fatura_linhas
        $this->dropColumn('{{%fatura_linhas}}', 'preco_unitario');
        $this->dropColumn('{{%fatura_linhas}}', 'quantidade');

        // Reverter criação de evento_produtos
        $this->dropForeignKey('fk_evento_produtos_produto', '{{%evento_produtos}}');
        $this->dropForeignKey('fk_evento_produtos_evento', '{{%evento_produtos}}');
        $this->dropIndex('uk_evento_produto', '{{%evento_produtos}}');
        $this->dropTable('{{%evento_produtos}}');
    }
}
