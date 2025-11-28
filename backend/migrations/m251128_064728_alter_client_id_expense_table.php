<?php

use yii\db\Migration;

/**
 * Class m251128_064728_alter_client_id_expense_table
 */
class m251128_064728_alter_client_id_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%expense}}', 'client_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%expense}}', 'client_id', $this->integer()->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251128_064728_alter_client_id_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
