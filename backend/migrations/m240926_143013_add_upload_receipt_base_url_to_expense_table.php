<?php

use yii\db\Migration;

/**
 * Class m240926_143013_add_upload_receipt_base_url_to_expense_table
 */
class m240926_143013_add_upload_receipt_base_url_to_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%expense}}', 'upload_receipt_base_url', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%expense}}', 'upload_receipt_base_url');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240926_143013_add_upload_receipt_base_url_to_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
