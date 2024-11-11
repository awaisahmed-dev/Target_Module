<?php

use yii\db\Migration;

/**
 * Class m241104_150125_alter_provider_name_length
 */
class m241104_150125_alter_provider_name_length extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%user_profile}}', 'firstname', $this->string(40));
        $this->alterColumn('{{%user_profile}}', 'lastname', $this->string(40));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%user_profile}}', 'firstname', $this->string(15));
        $this->alterColumn('{{%user_profile}}', 'lastname', $this->string(15));
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241104_150125_alter_provider_name_length cannot be reverted.\n";

        return false;
    }
    */
}
