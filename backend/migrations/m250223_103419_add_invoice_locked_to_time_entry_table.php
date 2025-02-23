<?php

use yii\db\Migration;

/**
 * Class m250223_103419_add_invoice_locked_to_time_entry_table
 */
class m250223_103419_add_invoice_locked_to_time_entry_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_entry}}', 'invoice_locked', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%time_entry}}', 'invoice_locked');

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250223_103419_add_invoice_locked_to_time_entry_table cannot be reverted.\n";

        return false;
    }
    */
}
