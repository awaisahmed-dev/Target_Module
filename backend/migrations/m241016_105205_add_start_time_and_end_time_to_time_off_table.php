<?php

use yii\db\Migration;

/**
 * Class m241016_105205_add_start_time_and_end_time_to_time_off_table
 */
class m241016_105205_add_start_time_and_end_time_to_time_off_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_off}}', 'start_time', $this->datetime());
        $this->addColumn('{{%time_off}}', 'end_time', $this->datetime());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%time_off}}', 'start_time');
        $this->dropColumn('{{%time_off}}', 'end_time');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241016_105205_add_start_time_and_end_time_to_time_off_table cannot be reverted.\n";

        return false;
    }
    */
}
