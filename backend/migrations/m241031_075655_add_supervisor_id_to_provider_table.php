<?php

use yii\db\Migration;

/**
 * Class m241031_075655_add_supervisor_id_to_provider_table
 */
class m241031_075655_add_supervisor_id_to_provider_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%provider}}', 'supervisor_id', $this->integer()->null());

        // Add foreign key for self-referencing supervisor relation
        $this->addForeignKey(
            'fk-provider-supervisor_id',
            '{{%provider}}',
            'supervisor_id',
            '{{%provider}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-provider-supervisor_id', '{{%provider}}');
    $this->dropColumn('{{%provider}}', 'supervisor_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241031_075655_add_supervisor_id_to_provider_table cannot be reverted.\n";

        return false;
    }
    */
}
