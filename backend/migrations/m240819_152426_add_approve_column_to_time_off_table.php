<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%time_off}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%user}}`
 */
class m240819_152426_add_approve_column_to_time_off_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_off}}', 'approved_by', $this->integer());
        $this->addColumn('{{%time_off}}', 'approved_at', $this->datetime());

        // creates index for column `approved_by`
        $this->createIndex(
            '{{%idx-time_off-approved_by}}',
            '{{%time_off}}',
            'approved_by'
        );

        // add foreign key for table `{{%user}}`
        $this->addForeignKey(
            '{{%fk-time_off-approved_by}}',
            '{{%time_off}}',
            'approved_by',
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
            '{{%fk-time_off-approved_by}}',
            '{{%time_off}}'
        );

        // drops index for column `approved_by`
        $this->dropIndex(
            '{{%idx-time_off-approved_by}}',
            '{{%time_off}}'
        );

        $this->dropColumn('{{%time_off}}', 'approved_by');
        $this->dropColumn('{{%time_off}}', 'approved_at');
    }
}
