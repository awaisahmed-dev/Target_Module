<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%service_type}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 */
class m240819_094703_create_service_type_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%service_type}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'name' => $this->string(),
            'details' => $this->text(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-service_type-organization_id}}',
            '{{%service_type}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-service_type-organization_id}}',
            '{{%service_type}}',
            'organization_id',
            '{{%organization}}',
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
            '{{%fk-service_type-organization_id}}',
            '{{%service_type}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-service_type-organization_id}}',
            '{{%service_type}}'
        );

        $this->dropTable('{{%service_type}}');
    }
}
