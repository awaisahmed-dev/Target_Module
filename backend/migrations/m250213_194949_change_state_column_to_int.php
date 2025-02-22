<?php

use yii\db\Migration;

/**
 * Class m250213_194949_change_state_column_to_int
 */
class m250213_194949_change_state_column_to_int extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%credentials}}', 'state', $this->integer()->notNull());

        // Add foreign key constraint
        $this->addForeignKey(
            'fk-credentials-state',  
            '{{%credentials}}',      
            'state',                 
            '{{%states}}',           
            'id',                   
            'CASCADE',              
            'CASCADE'                
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-credentials-state', '{{%credentials}}');

       
        $this->alterColumn('{{%credentials}}', 'state', $this->string(255)->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250213_194949_change_state_column_to_int cannot be reverted.\n";

        return false;
    }
    */
}
