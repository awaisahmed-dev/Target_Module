<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%due_payments}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%provider}}`
 */
class m240726_103347_create_due_payments_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%due_payments}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer()->notNull(),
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
            '{{%idx-due_payments-organization_id}}',
            '{{%due_payments}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-due_payments-organization_id}}',
            '{{%due_payments}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `provider_id`
        $this->createIndex(
            '{{%idx-due_payments-provider_id}}',
            '{{%due_payments}}',
            'provider_id'
        );

        // add foreign key for table `{{%provider}}`
        $this->addForeignKey(
            '{{%fk-due_payments-provider_id}}',
            '{{%due_payments}}',
            'provider_id',
            '{{%provider}}',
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
            '{{%fk-due_payments-organization_id}}',
            '{{%due_payments}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-due_payments-organization_id}}',
            '{{%due_payments}}'
        );

        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-due_payments-provider_id}}',
            '{{%due_payments}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-due_payments-provider_id}}',
            '{{%due_payments}}'
        );

        $this->dropTable('{{%due_payments}}');
    }
}
