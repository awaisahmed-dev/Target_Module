<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%issue_tracker}}`.
 */
class m240918_121908_create_issue_tracker_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%issue_tracker}}', [
            'id' => $this->primaryKey(),
            'logged_by' => $this->string(255)->notNull(),
            'subject' => $this->string(255)->notNull(),
            'details' => $this->text(),
            'type' => $this->string(255)->notNull(),
            'status' => $this->string(255)->notNull()->defaultValue('New'),
            'priority' => $this->string(255),
            'related_to' => $this->string(255),
            'date_created' => $this->date()->notNull(),
            'date_requested_by' => $this->date(),
            'assigned_to' => $this->string(255)->notNull(),
            'resolution' => $this->text(),
            'testing_steps' => $this->text(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%issue_tracker}}');
    }
}
