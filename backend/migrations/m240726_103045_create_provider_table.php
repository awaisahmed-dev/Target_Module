<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%provider}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 */
class m240726_103045_create_provider_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%provider}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'title' => $this->string(),
            'details' => $this->text(),
            'per_hour_fee' => $this->float(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-provider-organization_id}}',
            '{{%provider}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-provider-organization_id}}',
            '{{%provider}}',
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
            '{{%fk-provider-organization_id}}',
            '{{%provider}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-provider-organization_id}}',
            '{{%provider}}'
        );

        $this->dropTable('{{%provider}}');
    }
}
