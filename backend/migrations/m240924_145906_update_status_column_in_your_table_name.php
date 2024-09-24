<?php

use yii\db\Migration;

/**
 * Class m240924_145906_update_status_column_in_your_table_name
 */
class m240924_145906_update_status_column_in_your_table_name extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{issue_tracker}}', 'status', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{issue_tracker}}', 'status', $this->string());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240924_145906_update_status_column_in_your_table_name cannot be reverted.\n";

        return false;
    }
    */
}
