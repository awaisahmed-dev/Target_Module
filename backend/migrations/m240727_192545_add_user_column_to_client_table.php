<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%client}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%user}}`
 */
class m240727_192545_add_user_column_to_client_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client}}', 'user_id', $this->integer());

        // creates index for column `user_id`
        $this->createIndex(
            '{{%idx-client-user_id}}',
            '{{%client}}',
            'user_id'
        );

        // add foreign key for table `{{%user}}`
        $this->addForeignKey(
            '{{%fk-client-user_id}}',
            '{{%client}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%user}}`
        $this->dropForeignKey(
            '{{%fk-client-user_id}}',
            '{{%client}}'
        );

        // drops index for column `user_id`
        $this->dropIndex(
            '{{%idx-client-user_id}}',
            '{{%client}}'
        );

        $this->dropColumn('{{%client}}', 'user_id');
    }
}
