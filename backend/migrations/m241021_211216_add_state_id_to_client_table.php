<?php

use yii\db\Migration;

/**
 * Class m241021_211216_add_state_id_to_client_table
 */
class m241021_211216_add_state_id_to_client_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client}}', 'state_id', $this->integer()->after('organization_id')); 
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%client}}', 'state_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241021_211216_add_state_id_to_client_table cannot be reverted.\n";

        return false;
    }
    */
}
