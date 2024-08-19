<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%time_off}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 */
class m240819_094709_create_time_off_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%time_off}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer(),
            'details' => $this->text(),
            'start_date' => $this->date(),
            'end_date' => $this->date(),
            'shift' => $this->string(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-time_off-organization_id}}',
            '{{%time_off}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-time_off-organization_id}}',
            '{{%time_off}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );
        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-time_off-provider_id}}',
            '{{%time_off}}',
            'provider_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-time_off-provider_id}}',
            '{{%time_off}}',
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
            '{{%fk-time_off-organization_id}}',
            '{{%time_off}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-time_off-organization_id}}',
            '{{%time_off}}'
        );
        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-time_off-provider_id}}',
            '{{%time_off}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-time_off-provider_id}}',
            '{{%time_off}}'
        );

        $this->dropTable('{{%time_off}}');
    }
}
