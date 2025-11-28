<?php

use yii\db\Migration;

/**
 * Class m251106_173014_add_type_client_contract_to_contract_table
 */
class m251106_173014_add_type_client_contract_to_contract_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('contract', 'type_client_contract', $this->integer(11)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
         $this->dropColumn('{{%contract}}', 'type_client_contract');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251106_173014_add_type_client_contract_to_contract_table cannot be reverted.\n";

        return false;
    }
    */
}
