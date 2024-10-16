<?php

use yii\db\Migration;

/**
 * Class m241010_174420_add_fax_to_user_profile_table
 */
class m241010_174420_add_fax_to_user_profile_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user_profile', 'fax', $this->string()->null()->after('phone')); 
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('user_profile', 'fax');

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241010_174420_add_fax_to_user_profile_table cannot be reverted.\n";

        return false;
    }
    */
}
