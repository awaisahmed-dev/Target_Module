<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%developer_progress}}`.
 */
class m240729_181441_create_developer_progress_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%developer_progress}}', [
            'id' => $this->primaryKey(),
            'developer_id' => $this->integer(),
            'issue_id' => $this->integer(),
            'date' => $this->date(),
            'type' => $this->string(),
            'above_beyond_coding' => $this->float(),
            'superb_documentation' => $this->float(),
            'fail_to_communicate_understanding' => $this->float(),
            'fail_to_test_work' => $this->float(),
            'poor_error_handling' => $this->float(),
            'fail_to_update_status' => $this->float(),
            'delayed_rebase' => $this->float(),
            'excessive_time_spent' => $this->float(),
            'missing_work_log' => $this->float(),
            'grammatical_errors' => $this->float(),
            'total_score' => $this->float(),
            'status' => $this->integer(),
            'privacy_level' => $this->integer(),
            'created_at' => $this->integer(),
            'import_key' => $this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%developer_progress}}');
    }
}
