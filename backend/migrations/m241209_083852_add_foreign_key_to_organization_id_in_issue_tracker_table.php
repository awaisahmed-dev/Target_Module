<?php

use yii\db\Migration;

/**
 * Class m241209_083852_add_foreign_key_to_organization_id_in_issue_tracker_table
 */
class m241209_083852_add_foreign_key_to_organization_id_in_issue_tracker_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->update( '{{%issue_tracker}}',  ['organization_id' => '15']);

        $this->addForeignKey(
            'fk-issue_tracker-organization_id', 
            '{{%issue_tracker}}',              
            'organization_id',                 
            '{{%organization}}',               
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
        $this->dropForeignKey(
            'fk-issue_tracker-organization_id',
            '{{%issue_tracker}}'
        );
    }
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241209_083852_add_foreign_key_to_organization_id_in_issue_tracker_table cannot be reverted.\n";

        return false;
    }
    */

