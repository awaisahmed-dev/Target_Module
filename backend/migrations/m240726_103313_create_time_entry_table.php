<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%time_entry}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%provider}}`
 * - `{{%client}}`
 */
class m240726_103313_create_time_entry_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%time_entry}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer()->notNull(),
            'client_id' => $this->integer()->notNull(),
            'title' => $this->string(),
            'details' => $this->text(),
            'contract_id' => $this->integer(),
            'provider_fee' => $this->float(),
            'client_charge' => $this->float(),
            'start_time' => $this->datetime(),
            'end_time' => $this->datetime(),
            'count'=> $this->integer(),
            'is_locked' => $this->integer(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-time_entry-organization_id}}',
            '{{%time_entry}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-time_entry-organization_id}}',
            '{{%time_entry}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `provider_id`
        $this->createIndex(
            '{{%idx-time_entry-provider_id}}',
            '{{%time_entry}}',
            'provider_id'
        );

        // add foreign key for table `{{%provider}}`
        $this->addForeignKey(
            '{{%fk-time_entry-provider_id}}',
            '{{%time_entry}}',
            'provider_id',
            '{{%provider}}',
            'id',
            'CASCADE'
        );

        // creates index for column `client_id`
        $this->createIndex(
            '{{%idx-time_entry-client_id}}',
            '{{%time_entry}}',
            'client_id'
        );

        // add foreign key for table `{{%client}}`
        $this->addForeignKey(
            '{{%fk-time_entry-client_id}}',
            '{{%time_entry}}',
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
            '{{%fk-time_entry-organization_id}}',
            '{{%time_entry}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-time_entry-organization_id}}',
            '{{%time_entry}}'
        );

        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-time_entry-provider_id}}',
            '{{%time_entry}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-time_entry-provider_id}}',
            '{{%time_entry}}'
        );

        // drops foreign key for table `{{%client}}`
        $this->dropForeignKey(
            '{{%fk-time_entry-client_id}}',
            '{{%time_entry}}'
        );

        // drops index for column `client_id`
        $this->dropIndex(
            '{{%idx-time_entry-client_id}}',
            '{{%time_entry}}'
        );

        $this->dropTable('{{%time_entry}}');
    }
}
