<?php

use yii\db\Migration;

/**
 * Class m260126_185107_create_rate_card_tables
 */
class m260126_185107_create_rate_card_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%rate_card}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(),
            'service_id' => $this->integer()->notNull(),
            'contract_type' => $this->integer(),
            'client_id' => $this->integer(),
            'provider_id' => $this->integer(),
            'amount' => $this->float()->notNull(),
            'start_date' => $this->date(),
            'end_date' => $this->date(),
            'status' => $this->integer()->defaultValue(1),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // Optional: add foreign keys
        $this->addForeignKey('fk-rate_card-service', '{{%rate_card}}', 'service_id', '{{%service}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-rate_card-client', '{{%rate_card}}', 'client_id', '{{%client}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-rate_card-provider', '{{%rate_card}}', 'provider_id', '{{%provider}}', 'id', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-rate_card-service', '{{%rate_card}}');
        $this->dropForeignKey('fk-rate_card-client', '{{%rate_card}}');

        $this->dropForeignKey('fk-rate_card-provider', '{{%rate_card}}');
        $this->dropTable('{{%rate_card}}');

        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260126_185107_create_rate_card_tables cannot be reverted.\n";

        return false;
    }
    */
}
