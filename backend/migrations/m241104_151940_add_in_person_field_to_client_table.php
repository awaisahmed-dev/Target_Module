<?php

use yii\db\Migration;

/**
 * Class m241104_151940_add_in_person_field_to_client_table
 */
class m241104_151940_add_in_person_field_to_client_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client}}', 'in_person', $this->float());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%client}}', 'in_person');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241104_151940_add_in_person_field_to_client_table cannot be reverted.\n";

        return false;
    }
    */
}
