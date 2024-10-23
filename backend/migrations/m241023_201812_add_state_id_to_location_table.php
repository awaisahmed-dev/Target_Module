<?php

use yii\db\Migration;

/**
 * Class m241023_201812_add_state_id_to_location_table
 */
class m241023_201812_add_state_id_to_location_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('location', 'state_id', $this->integer(11)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('location', 'state_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241023_201812_add_state_id_to_location_table cannot be reverted.\n";

        return false;
    }
    */
}
