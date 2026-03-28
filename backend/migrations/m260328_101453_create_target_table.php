<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%target}}`.
 */
class m260328_101453_create_target_table extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        $this->createTable('{{%target}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year' => $this->integer()->notNull(),
            'organization_id' => $this->integer()->notNull(),
            'account_id' => $this->integer()->notNull(),
            'status' => $this->integer()->defaultValue(1),
            'created_by' => $this->integer()->notNull(),
            'updated_by' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%target}}');
    }
}
