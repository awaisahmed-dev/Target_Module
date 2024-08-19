<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%location}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 */
class m240819_094655_create_location_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%location}}', [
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

        // creates index for column ` organization_id`
        $this->createIndex(
            '{{%idx-location- organization_id}}',
            '{{%location}}',
            ' organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-location- organization_id}}',
            '{{%location}}',
            ' organization_id',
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
            '{{%fk-location- organization_id}}',
            '{{%location}}'
        );

        // drops index for column ` organization_id`
        $this->dropIndex(
            '{{%idx-location- organization_id}}',
            '{{%location}}'
        );

        $this->dropTable('{{%location}}');
    }
}
