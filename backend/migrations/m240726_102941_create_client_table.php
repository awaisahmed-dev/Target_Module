<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%client}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 */
class m240726_102941_create_client_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%client}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'title' => $this->string(),
            'details' => $this->text(),
            'per_hour_charge' => $this->float(),
            'monthly_charge' => $this->float(),
            'fix_charge' => $this->float(),
            'status' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-client-organization_id}}',
            '{{%client}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-client-organization_id}}',
            '{{%client}}',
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
            '{{%fk-client-organization_id}}',
            '{{%client}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-client-organization_id}}',
            '{{%client}}'
        );

        $this->dropTable('{{%client}}');
    }
}
