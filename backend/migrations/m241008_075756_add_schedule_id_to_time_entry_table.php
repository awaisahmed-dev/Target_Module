<?php

use yii\db\Migration;

/**
 * Class m241008_075756_add_schedule_id_to_time_entry_table
 */
class m241008_075756_add_schedule_id_to_time_entry_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_entry}}', 'schedule_id', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%time_entry}}', 'schedule_id');
    }

    

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241008_075756_add_schedule_id_to_time_entry_table cannot be reverted.\n";

        return false;
    }
    */
}
