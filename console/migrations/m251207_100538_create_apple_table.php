<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%apple}}`.
 */
class m251207_100538_create_apple_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%apple}}', [
            'id' => $this->primaryKey(),
            'color' => $this->string(50)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'fallen_at' => $this->integer()->null(),
            'status' => $this->string(20)->notNull()->defaultValue('on_tree'),
            'size' => $this->decimal(3, 2)->notNull()->defaultValue(1.00),
            'spoiled_at' => $this->integer()->null(),
        ]);

        $this->createIndex('idx-apple-status', '{{%apple}}', 'status');
        $this->createIndex('idx-apple-created_at', '{{%apple}}', 'created_at');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%apple}}');
    }
}
