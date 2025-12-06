<?php

use yii\db\Migration;

/**
 * Handles adding billable_to and contract_id columns to table `{{%expense}}`.
 */
class m251115_120000_add_billable_to_expense extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add billable_to column
        $this->addColumn('{{%expense}}', 'billable_to', "ENUM('client','internal') NOT NULL DEFAULT 'internal' AFTER status");
        
        // Add contract_id column
        $this->addColumn('{{%expense}}', 'contract_id', $this->integer()->null()->after('client_id'));
        
        // Create index for contract_id
        $this->createIndex(
            '{{%idx-expense-contract_id}}',
            '{{%expense}}',
            'contract_id'
        );
        
        // Add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-expense-contract_id}}',
            '{{%expense}}',
            'contract_id',
            '{{%contract}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
        
        // Migrate existing data based on type
        // Note: type column is string(255) in database
        
        // BLS Training (type='5') is definitely client billable
        $this->update('{{%expense}}', ['billable_to' => 'client'], ['type' => '5']);
        
        // Types 0-4 are definitely internal billable (License, Malpractice, DEA, Shipping, QIC CME)
        $this->update('{{%expense}}', ['billable_to' => 'internal'], ['type' => ['0', '1', '2', '3', '4']]);
        
        // Type '6' (Other) can be either client or internal
        // Default to 'internal' since that's the column default
        // Users will need to manually update these records if they are client billable
        $this->update('{{%expense}}', ['billable_to' => 'internal'], ['type' => '6']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Drop foreign key for table `{{%contract}}`
        $this->dropForeignKey(
            '{{%fk-expense-contract_id}}',
            '{{%expense}}'
        );
        
        // Drop index for column `contract_id`
        $this->dropIndex(
            '{{%idx-expense-contract_id}}',
            '{{%expense}}'
        );
        
        // Drop contract_id column
        $this->dropColumn('{{%expense}}', 'contract_id');
        
        // Drop billable_to column
        $this->dropColumn('{{%expense}}', 'billable_to');
    }
}
