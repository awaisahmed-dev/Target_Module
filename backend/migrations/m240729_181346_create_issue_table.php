<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%issue}}`.
 */
class m240729_181346_create_issue_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%issue}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(),
            'details' => $this->text(),
            'status' => $this->text(),
            'provider_id' => $this->integer(),
            'developer_id' => $this->integer(),
            'status' => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%issue}}');
    }
}
