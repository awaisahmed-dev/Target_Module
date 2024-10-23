<?php

use yii\db\Migration;

/**
 * Class m241023_200556_add_state_id_to_user_profile
 */
class m241023_200556_add_state_id_to_user_profile extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user_profile', 'state_id', $this->integer(11)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('user_profile', 'state_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241023_200556_add_state_id_to_user_profile cannot be reverted.\n";

        return false;
    }
    */
}
