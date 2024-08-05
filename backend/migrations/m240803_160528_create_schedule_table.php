<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%schedule}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%provider}}`
 * - `{{%client}}`
 * - `{{%contract}}`
 */
class m240803_160528_create_schedule_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%schedule}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer()->notNull(),
            'client_id' => $this->integer()->notNull(),
            'contract_id' => $this->integer()->notNull(),
            'title' => $this->string(),
            
            'day_of_week' =>$this->integer()->notNull(), // Schedule will repeate every week.
            'date' => $this->date(), // Schedule for single date only. 
            'start_time' => $this->string(),
            'end_time' => $this->string(),
            
            'expiry_date' => $this->date(),
            'details' => $this->text(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-schedule-organization_id}}',
            '{{%schedule}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-schedule-organization_id}}',
            '{{%schedule}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `provider_id`
        $this->createIndex(
            '{{%idx-schedule-provider_id}}',
            '{{%schedule}}',
            'provider_id'
        );

        // add foreign key for table `{{%provider}}`
        $this->addForeignKey(
            '{{%fk-schedule-provider_id}}',
            '{{%schedule}}',
            'provider_id',
            '{{%provider}}',
            'id',
            'CASCADE'
        );

        // creates index for column `client_id`
        $this->createIndex(
            '{{%idx-schedule-client_id}}',
            '{{%schedule}}',
            'client_id'
        );

        // add foreign key for table `{{%client}}`
        $this->addForeignKey(
            '{{%fk-schedule-client_id}}',
            '{{%schedule}}',
            'client_id',
            '{{%client}}',
            'id',
            'CASCADE'
        );
        // creates index for column `contract_id`
        $this->createIndex(
            '{{%idx-schedule-contract_id}}',
            '{{%schedule}}',
            'contract_id'
        );

        // add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-schedule-contract_id}}',
            '{{%schedule}}',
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
        // drops foreign key for table `{{%organization}}`
        $this->dropForeignKey(
            '{{%fk-schedule-organization_id}}',
            '{{%schedule}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-schedule-organization_id}}',
            '{{%schedule}}'
        );

        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-schedule-provider_id}}',
            '{{%schedule}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-schedule-provider_id}}',
            '{{%schedule}}'
        );

        // drops foreign key for table `{{%client}}`
        $this->dropForeignKey(
            '{{%fk-schedule-client_id}}',
            '{{%schedule}}'
        );

        // drops index for column `client_id`
        $this->dropIndex(
            '{{%idx-schedule-client_id}}',
            '{{%schedule}}'
        );
        // drops foreign key for table `{{%contract}}`
        $this->dropForeignKey(
            '{{%fk-schedule-contract_id}}',
            '{{%schedule}}'
        );

        // drops index for column `contract_id`
        $this->dropIndex(
            '{{%idx-schedule-contract_id}}',
            '{{%schedule}}'
        );

        $this->dropTable('{{%schedule}}');
    }
}
