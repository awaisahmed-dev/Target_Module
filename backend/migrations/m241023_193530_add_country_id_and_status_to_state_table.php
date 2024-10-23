<?php

use yii\db\Migration;

/**
 * Class m241023_193530_add_country_id_and_status_to_state_table
 */
class m241023_193530_add_country_id_and_status_to_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('states', 'country_id', $this->integer()->null());
        $this->addColumn('states', 'status', $this->string(50)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('states', 'country_id');
        $this->dropColumn('states', 'status');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241023_193530_add_country_id_and_status_to_state_table cannot be reverted.\n";

        return false;
    }
    */
}
