<?php

use yii\db\Migration;

/**
 * Class m240819_132422_add_client_id_in_location_table
 */
class m240819_132422_add_client_id_in_location_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->addColumn('{{%location}}', 'client_id', $this->integer());

        // creates index for column `client_id`
        $this->createIndex(
            '{{%idx-invoice-client_id}}',
            '{{%location}}',
            'client_id'
        );

        // add foreign key for table `{{%client}}`
        $this->addForeignKey(
            '{{%fk-location-client_id}}',
            '{{%location}}',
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
        $this->dropColumn('{{%location}}', 'client_id');

        // drops index for column `contract_id`
        $this->dropIndex(
            '{{%idx-location-client_id}}',
            '{{%location}}'
        );

        // drops foreign key for table `{{%invoice}}`
        $this->dropForeignKey(
            '{{%fk-location-client_id}}',
            '{{%location}}'
        );
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240819_132422_add_client_id_in_location_table cannot be reverted.\n";

        return false;
    }
    */
}
