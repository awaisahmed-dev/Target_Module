<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%client_evaluation}}`.
 */
class m250925_171738_create_client_evaluation_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%client_evaluation}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer(),
            'client_id' => $this->integer()->notNull(),
            'new_eval_time' => $this->string(),
            'follow_up_time' => $this->string()->notNull(),
            'hours_standard' => $this->string(),
            'max_evals' => $this->string(),
            'max_folllow_up' => $this->string(),
            'type' => $this->string(),
            'details' => $this->text(),
            'status' => $this->integer()->notNull(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-client_evaluation-organization_id}}',
            '{{%client_evaluation}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-client_evaluation-organization_id}}',
            '{{%client_evaluation}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `client_id`
        $this->createIndex(
            '{{%idx-client_evaluation-client_id}}',
            '{{%client_evaluation}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-client_evaluation-client_id}}',
            '{{%client_evaluation}}',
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

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-client_evaluation-organization_id}}',
            '{{%client_evaluation}}'
        );

        // drops foreign key for table `{{%organization_id}}`
        $this->dropForeignKey(
            '{{%fk-client_evaluation-organization_id}}',
            '{{%client_evaluation}}'
        );
        // drops index for column `client_id`
        $this->dropIndex(
            '{{%idx-client_evaluation-client_id}}',
            '{{%client_evaluation}}'
        );

        // drops foreign key for table `{{%client}}`
        $this->dropForeignKey(
            '{{%fk-client_evaluation-client_id}}',
            '{{%client_evaluation}}'
        );

        $this->dropTable('{{%client_evaluation}}');
    }

    
}
