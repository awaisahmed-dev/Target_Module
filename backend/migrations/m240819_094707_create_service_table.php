<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%service}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 */
class m240819_094707_create_service_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%service}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'name' => $this->string(),
            'category_id' => $this->integer(),
            'type_id' => $this->integer(),
            'details' => $this->text(),
            'basic_fee' => $this->float(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-service-organization_id}}',
            '{{%service}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-service-organization_id}}',
            '{{%service}}',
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
            '{{%fk-service-organization_id}}',
            '{{%service}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-service-organization_id}}',
            '{{%service}}'
        );

        $this->dropTable('{{%service}}');
    }
}
