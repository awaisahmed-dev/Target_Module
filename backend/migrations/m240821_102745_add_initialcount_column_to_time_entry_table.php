<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%time_entry}}`.
 */
class m240821_102745_add_initialcount_column_to_time_entry_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_entry}}', 'initial_count', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%time_entry}}', 'initial_count');
    }
}
