<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%contract}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%client}}`
 * - `{{%provider}}`
 */
class m240726_103117_create_contract_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%contract}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'client_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer()->notNull(),
            'title' => $this->string(),
            'details' => $this->text(),
            'type'=> $this->integer(),
            'provider_fee' => $this->float(),
            'additional_fee_label' => $this->string(),
            'additional_fee' => $this->float(),
            'client_charges' => $this->float(),
            'currency' => $this->integer(),
            'start_date' => $this->date(),
            'end_date' => $this->date(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-contract-organization_id}}',
            '{{%contract}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-contract-organization_id}}',
            '{{%contract}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `client_id`
        $this->createIndex(
            '{{%idx-contract-client_id}}',
            '{{%contract}}',
            'client_id'
        );

        // add foreign key for table `{{%client}}`
        $this->addForeignKey(
            '{{%fk-contract-client_id}}',
            '{{%contract}}',
            'client_id',
            '{{%client}}',
            'id',
            'CASCADE'
        );

        // creates index for column `provider_id`
        $this->createIndex(
            '{{%idx-contract-provider_id}}',
            '{{%contract}}',
            'provider_id'
        );

        // add foreign key for table `{{%provider}}`
        $this->addForeignKey(
            '{{%fk-contract-provider_id}}',
            '{{%contract}}',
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
            '{{%fk-contract-organization_id}}',
            '{{%contract}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-contract-organization_id}}',
            '{{%contract}}'
        );

        // drops foreign key for table `{{%client}}`
        $this->dropForeignKey(
            '{{%fk-contract-client_id}}',
            '{{%contract}}'
        );

        // drops index for column `client_id`
        $this->dropIndex(
            '{{%idx-contract-client_id}}',
            '{{%contract}}'
        );

        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-contract-provider_id}}',
            '{{%contract}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-contract-provider_id}}',
            '{{%contract}}'
        );

        $this->dropTable('{{%contract}}');
    }
}
