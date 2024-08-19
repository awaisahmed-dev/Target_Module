<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%service_feedback}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%provider}}`
 * - `{{%time_entry}}`
 */
class m240819_094711_create_service_feedback_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%service_feedback}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer(),
            'time_entry_id' => $this->integer(),
            'time_entry_date' => $this->date(),
            'scheduled_patients' => $this->integer(),
            'new_patients' => $this->integer(),
            'follow_up' => $this->integer(),
            'no_show' => $this->integer(),
            'details' => $this->text(),
            'is_private' => $this->integer(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-service_feedback-organization_id}}',
            '{{%service_feedback}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-service_feedback-organization_id}}',
            '{{%service_feedback}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `provider_id`
        $this->createIndex(
            '{{%idx-service_feedback-provider_id}}',
            '{{%service_feedback}}',
            'provider_id'
        );

        // add foreign key for table `{{%provider}}`
        $this->addForeignKey(
            '{{%fk-service_feedback-provider_id}}',
            '{{%service_feedback}}',
            'provider_id',
            '{{%provider}}',
            'id',
            'CASCADE'
        );

        // creates index for column `time_entry_id`
        $this->createIndex(
            '{{%idx-service_feedback-time_entry_id}}',
            '{{%service_feedback}}',
            'time_entry_id'
        );

        // add foreign key for table `{{%time_entry}}`
        $this->addForeignKey(
            '{{%fk-service_feedback-time_entry_id}}',
            '{{%service_feedback}}',
            'time_entry_id',
            '{{%time_entry}}',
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
            '{{%fk-service_feedback-organization_id}}',
            '{{%service_feedback}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-service_feedback-organization_id}}',
            '{{%service_feedback}}'
        );

        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-service_feedback-provider_id}}',
            '{{%service_feedback}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-service_feedback-provider_id}}',
            '{{%service_feedback}}'
        );

        // drops foreign key for table `{{%time_entry}}`
        $this->dropForeignKey(
            '{{%fk-service_feedback-time_entry_id}}',
            '{{%service_feedback}}'
        );

        // drops index for column `time_entry_id`
        $this->dropIndex(
            '{{%idx-service_feedback-time_entry_id}}',
            '{{%service_feedback}}'
        );

        $this->dropTable('{{%service_feedback}}');
    }
}
