<?php

use yii\db\Migration;

/**
 * Handles adding columns to tables `{{%invoice}}` and `{{%due_payments}}`.
 */
class m240814_073925_add_contractid_column_to_invoiceNDuePayments_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%invoice}}', 'contract_id', $this->integer());
        $this->addColumn('{{%due_payments}}', 'contract_id', $this->integer());

        // creates index for column `contract_id`
        $this->createIndex(
            '{{%idx-invoice-contract_id}}',
            '{{%invoice}}',
            'contract_id'
        );

        // add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-invoice-contract_id}}',
            '{{%invoice}}',
            'contract_id',
            '{{%contract}}',
            'id',
            'CASCADE'
        );
        // creates index for column `contract_id`
        $this->createIndex(
            '{{%idx-due_payments-contract_id}}',
            '{{%due_payments}}',
            'contract_id'
        );

        // add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-due_payments-contract_id}}',
            '{{%due_payments}}',
            'contract_id',
            '{{%contract}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%invoice}}', 'contract_id');
        $this->dropColumn('{{%due_payments}}', 'contract_id');

        // drops index for column `contract_id`
        $this->dropIndex(
            '{{%idx-invoice-contract_id}}',
            '{{%invoice}}'
        );

        // drops foreign key for table `{{%invoice}}`
        $this->dropForeignKey(
            '{{%fk-invoice-contract_id}}',
            '{{%invoice}}'
        );
        
        // drops index for column `contract_id`
        $this->dropIndex(
            '{{%idx-due_payments-contract_id}}',
            '{{%due_payments}}'
        );

        // drops foreign key for table `{{%due_payments}}`
        $this->dropForeignKey(
            '{{%fk-due_payments-contract_id}}',
            '{{%due_payments}}'
        );
    }
}
