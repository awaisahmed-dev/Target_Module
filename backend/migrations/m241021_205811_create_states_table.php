<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%states}}`.
 */
class m241021_205811_create_states_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%states}}', [
            'id' => $this->primaryKey(),
            'state_name' => $this->string()->notNull(),
            'state_abbreviation' => $this->string(3)->notNull(),
            'country' => $this->string()->notNull(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%states}}');
    }
}
