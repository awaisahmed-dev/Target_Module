<?php

use yii\db\Migration;

/**
 * Class m251207_184910_add_is_locked_to_expense_table
 */
class m251207_184910_add_is_locked_to_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%expense}}', 'is_locked', $this->integer()->defaultValue(0));
        $this->addColumn('{{%expense}}', 'invoice_locked', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%expense}}', 'is_locked');
        $this->dropColumn('{{%expense}}', 'invoice_locked');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251207_184910_add_is_locked_to_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
