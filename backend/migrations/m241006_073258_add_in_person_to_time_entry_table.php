<?php

use yii\db\Migration;

/**
 * Class m241006_073258_add_in_person_to_time_entry_table
 */
class m241006_073258_add_in_person_to_time_entry_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_entry}}', 'in_person', $this->integer()->null());
        $this->addColumn('{{%time_entry}}', 'type', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%time_entry}}', 'in_person');
        $this->dropColumn('{{%time_entry}}', 'type');

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241006_073258_add_in_person_to_time_entry_table cannot be reverted.\n";

        return false;
    }
    */
}
