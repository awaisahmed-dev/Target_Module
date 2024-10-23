<?php

use yii\db\Migration;

/**
 * Class m241023_194925_add_state_id_to_provider_table
 */
class m241023_194925_add_state_id_to_provider_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('provider', 'state_id', $this->integer(11)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('provider', 'state_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241023_194925_add_state_id_to_provider_table cannot be reverted.\n";

        return false;
    }
    */
}
