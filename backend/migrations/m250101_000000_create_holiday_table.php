<?php

use yii\db\Migration;

class m250101_000000_create_holiday_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%holiday}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'date' => $this->date()->notNull(),
            'repeat_yearly' => $this->boolean()->defaultValue(1),
            'organization_id' => $this->integer()->notNull(),
            'status' => $this->integer()->defaultValue(1),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex(
            '{{%idx-holiday-organization_id}}',
            '{{%holiday}}',
            'organization_id'
        );

        $this->createIndex(
            '{{%idx-holiday-date}}',
            '{{%holiday}}',
            'date'
        );

        $this->addForeignKey(
            '{{%fk-holiday-organization_id}}',
            '{{%holiday}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey(
            '{{%fk-holiday-organization_id}}',
            '{{%holiday}}'
        );

        $this->dropIndex(
            '{{%idx-holiday-organization_id}}',
            '{{%holiday}}'
        );

        $this->dropIndex(
            '{{%idx-holiday-date}}',
            '{{%holiday}}'
        );

        $this->dropTable('{{%holiday}}');
    }
}