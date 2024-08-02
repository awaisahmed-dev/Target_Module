<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%provider}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%user}}`
 */
class m240727_184331_add_user_column_to_provider_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%provider}}', 'user_id', $this->integer(11)->notNull());

        // creates index for column `user_id`
        $this->createIndex(
            '{{%idx-provider-user_id}}',
            '{{%provider}}',
            'user_id'
        );

        // add foreign key for table `{{%user}}`
        $this->addForeignKey(
            '{{%fk-provider-user_id}}',
            '{{%provider}}',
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
            '{{%fk-provider-user_id}}',
            '{{%provider}}'
        );

        // drops index for column `user_id`
        $this->dropIndex(
            '{{%idx-provider-user_id}}',
            '{{%provider}}'
        );

        $this->dropColumn('{{%provider}}', 'user_id');
    }
}
