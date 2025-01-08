<?php

use yii\db\Migration;

/**
 * Class m250104_193802_update_time_entry_defaults
 */
class m250104_193802_update_time_entry_defaults extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
 // Update existing NULL values to 0
 $this->update('time_entry', ['is_locked' => 0], ['is_locked' => null]);
 $this->update('time_entry', ['is_private' => 0], ['is_private' => null]);
 $this->update('time_entry', ['is_approved' => 0], ['is_approved' => null]);

 // Alter columns to set default values to 0
 $this->alterColumn('time_entry', 'is_locked', $this->integer()->defaultValue(0));
 $this->alterColumn('time_entry', 'is_private', $this->integer()->defaultValue(0));
 $this->alterColumn('time_entry', 'is_approved', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('time_entry', 'is_locked', $this->integer()->defaultValue(null));
        $this->alterColumn('time_entry', 'is_private', $this->integer()->defaultValue(null));
        $this->alterColumn('time_entry', 'is_approved', $this->integer()->defaultValue(null));
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250104_193802_update_time_entry_defaults cannot be reverted.\n";

        return false;
    }
    */
}
