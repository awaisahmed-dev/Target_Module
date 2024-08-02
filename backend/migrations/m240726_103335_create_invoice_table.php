<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%invoice}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%client}}`
 */
class m240726_103335_create_invoice_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%invoice}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'client_id' => $this->integer()->notNull(),
            'title' => $this->string(),
            'details' => $this->text(),
            'date' => $this->date(),
            'total_amount' => $this->float(),
            'payment_status' => $this->integer(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-invoice-organization_id}}',
            '{{%invoice}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-invoice-organization_id}}',
            '{{%invoice}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `client_id`
        $this->createIndex(
            '{{%idx-invoice-client_id}}',
            '{{%invoice}}',
            'client_id'
        );

        // add foreign key for table `{{%client}}`
        $this->addForeignKey(
            '{{%fk-invoice-client_id}}',
            '{{%invoice}}',
            'client_id',
            '{{%client}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%organization}}`
        $this->dropForeignKey(
            '{{%fk-invoice-organization_id}}',
            '{{%invoice}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-invoice-organization_id}}',
            '{{%invoice}}'
        );

        // drops foreign key for table `{{%client}}`
        $this->dropForeignKey(
            '{{%fk-invoice-client_id}}',
            '{{%invoice}}'
        );

        // drops index for column `client_id`
        $this->dropIndex(
            '{{%idx-invoice-client_id}}',
            '{{%invoice}}'
        );

        $this->dropTable('{{%invoice}}');
    }
}
