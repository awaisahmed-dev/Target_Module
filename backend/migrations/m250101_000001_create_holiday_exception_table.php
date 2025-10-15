<?php

use yii\db\Migration;

class m250101_000001_create_holiday_exception_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%holiday_exception}}', [
            'id' => $this->primaryKey(),
            'holiday_id' => $this->integer()->notNull(),
            'state_id' => $this->integer(),
            'client_id' => $this->integer(),
            'location_id' => $this->integer(),
            'provider_id' => $this->integer(),
            'entity_type' => $this->string(50)->notNull(),
            'organization_id' => $this->integer()->notNull(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex(
            '{{%idx-holiday_exception-holiday_id}}',
            '{{%holiday_exception}}',
            'holiday_id'
        );

        $this->createIndex(
            '{{%idx-holiday_exception-organization_id}}',
            '{{%holiday_exception}}',
            'organization_id'
        );

        $this->createIndex(
            '{{%idx-holiday_exception-client_id}}',
            '{{%holiday_exception}}',
            'client_id'
        );

        $this->createIndex(
            '{{%idx-holiday_exception-location_id}}',
            '{{%holiday_exception}}',
            'location_id'
        );

        $this->createIndex(
            '{{%idx-holiday_exception-provider_id}}',
            '{{%holiday_exception}}',
            'provider_id'
        );

        $this->addForeignKey(
            '{{%fk-holiday_exception-holiday_id}}',
            '{{%holiday_exception}}',
            'holiday_id',
            '{{%holiday}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-holiday_exception-organization_id}}',
            '{{%holiday_exception}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-holiday_exception-client_id}}',
            '{{%holiday_exception}}',
            'client_id',
            '{{%client}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-holiday_exception-location_id}}',
            '{{%holiday_exception}}',
            'location_id',
            '{{%location}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-holiday_exception-provider_id}}',
            '{{%holiday_exception}}',
            'provider_id',
            '{{%provider}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-holiday_exception-state_id}}',
            '{{%holiday_exception}}',
            'state_id',
            '{{%states}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey(
            '{{%fk-holiday_exception-holiday_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropForeignKey(
            '{{%fk-holiday_exception-organization_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropForeignKey(
            '{{%fk-holiday_exception-client_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropForeignKey(
            '{{%fk-holiday_exception-location_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropForeignKey(
            '{{%fk-holiday_exception-provider_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropForeignKey(
            '{{%fk-holiday_exception-state_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropIndex(
            '{{%idx-holiday_exception-holiday_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropIndex(
            '{{%idx-holiday_exception-organization_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropIndex(
            '{{%idx-holiday_exception-client_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropIndex(
            '{{%idx-holiday_exception-location_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropIndex(
            '{{%idx-holiday_exception-provider_id}}',
            '{{%holiday_exception}}'
        );

        $this->dropTable('{{%holiday_exception}}');
    }
}