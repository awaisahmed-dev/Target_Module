<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%expense}}`.
 */
class m240918_165630_create_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%expense}}', [
            'id' => $this->primaryKey(),
            'expense_report_by_user' => $this->string(255)->notNull(),
            'subject' => $this->string(255)->notNull(),
            'details_description' => $this->text(), 
            'type' => $this->string(255)->notNull(),
            'client' =>$this->string(255)->notNull(),
            'status' => $this->integer(), 
            'date' => $this->date()->notNull(), 
            'total_amount' => $this->decimal(10, 2),
            'upload_receipt' => $this->string(255),
            'created_by' => $this->integer(), 
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(), 
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%expense}}');
    }
}
