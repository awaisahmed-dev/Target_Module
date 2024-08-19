<?php

use yii\db\Migration;

/**
 * Class m240819_094714_update_contract
 */
class m240819_094714_update_contract extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%contract}}', 'service_id', $this->integer());
        $this->addColumn('{{%contract}}', 'duration', $this->float());
        $this->addColumn('{{%contract}}', 'provider_occurance_fee', $this->float());
        $this->addColumn('{{%contract}}', 'fix_price', $this->float());
        $this->addColumn('{{%contract}}', 'threshold', $this->float());

        // creates index for column `service_id`
        $this->createIndex(
            '{{%idx-contract-service_id}}',
            '{{%contract}}',
            'service_id'
        );

        // add foreign key for table `{{%service}}`
        $this->addForeignKey(
            '{{%fk-contract-service_id}}',
            '{{%contract}}',
            'service_id',
            '{{%service}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240819_063446_update_contract cannot be reverted.\n";

        $this->dropColumn('{{%contract}}', 'service_id');

        // drops index for column `service_id`
        $this->dropIndex(
            '{{%idx-service-contract_id}}',
            '{{%contract}}'
        );

        // drops foreign key for table `{{%invoice}}`
        $this->dropForeignKey(
            '{{%fk-contract-service_id}}',
            '{{%contract}}'
        );

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240819_094714_update_contract cannot be reverted.\n";

        return false;
    }
    */
}
