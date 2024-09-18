<?php

use yii\db\Migration;

/**
 * Class m240918_121400_rename_issue_tracker
 */
class m240918_121400_rename_issue_tracker extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameTable('issue_tracker', 'issue_trackerf');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->renameTable('issue_trackerf', 'issue_tracker');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240918_121400_rename_issue_tracker cannot be reverted.\n";

        return false;
    }
    */
}
