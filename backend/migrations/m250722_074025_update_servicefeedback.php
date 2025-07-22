<?php

use yii\db\Migration;

/**
 * Class m250722_074025_update_servicefeedback
 */
class m250722_074025_update_servicefeedback extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('service_feedback', 'time_entry_date', $this->dateTime());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->alterColumn('service_feedback', 'time_entry_date', $this->date());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250722_074025_update_servicefeedback cannot be reverted.\n";

        return false;
    }
    */
}
