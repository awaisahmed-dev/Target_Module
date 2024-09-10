<?php

use yii\db\Migration;

/**
 * Class m240910_070913_add_state_in_credentials_table
 */
class m240910_070913_add_state_in_credentials_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%credentials}}', 'state', $this->string());            
        $this->addColumn('{{%credentials}}', 'status', $this->string());            
        $this->addColumn('{{%credentials}}', 'created_by', $this->string());            
        $this->addColumn('{{%credentials}}', 'updated_by', $this->string());            
        $this->addColumn('{{%credentials}}', 'created_at', $this->string());            
        $this->addColumn('{{%credentials}}', 'updated_at', $this->string());            
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%credentials}}', 'state');            
        $this->dropColumn('{{%credentials}}', 'status');            
        $this->dropColumn('{{%credentials}}', 'created_by');            
        $this->dropColumn('{{%credentials}}', 'updated_by');            
        $this->dropColumn('{{%credentials}}', 'created_at');            
        $this->dropColumn('{{%credentials}}', 'updated_at'); 

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240910_070913_add_state_in_credentials_table cannot be reverted.\n";

        return false;
    }
    */
}
