<?php

use yii\db\Migration;

/**
 * Class m241006_074024_add_start_time_to_schedule_table
 */
class m241006_074024_add_start_time_to_schedule_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%schedule}}', 'start_date', $this->date());
        $this->addColumn('{{%schedule}}', 'end_date', $this->date());
        $this->addColumn('{{%schedule}}', 'follow_contract_dates', $this->integer()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%schedule}}', 'start_date');
        $this->dropColumn('{{%schedule}}', 'end_date');
        $this->dropColumn('{{%schedule}}', 'follow_contract_dates');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241006_074024_add_start_time_to_schedule_table cannot be reverted.\n";

        return false;
    }
    */
}
