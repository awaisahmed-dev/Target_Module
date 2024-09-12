<?php

use yii\db\Migration;

/**
 * Class m240912_134151_change_field_types_in_issuetracker
 */
class m240912_134151_change_field_types_in_issuetracker extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('issue_tracker', 'logged_by', $this->string(255)->notNull());
        $this->alterColumn('issue_tracker', 'assigned_to', $this->string(255)->notNull());
        $this->alterColumn('issue_tracker', 'resolution', $this->longText());
        $this->alterColumn('issue_tracker', 'testing_steps', $this->longText());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240912_134151_change_field_types_in_issuetracker cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240912_134151_change_field_types_in_issuetracker cannot be reverted.\n";

        return false;
    }
    */
}
