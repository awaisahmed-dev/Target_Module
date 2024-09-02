<?php

use yii\db\Migration;

/**
 * Class m240902_142402_add_ratecolunms_in_provider_n_contract_tables
 */
class m240902_142402_add_ratecolunms_in_provider_n_contract_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%provider}}', 'per_occurence_initial_fee', $this->integer());
        $this->addColumn('{{%provider}}', 'per_occurence_follow_up_fee', $this->float());
        $this->addColumn('{{%provider}}', 'np_supervision_fee', $this->float());
        $this->addColumn('{{%provider}}', 'per_day_fee', $this->float());

        $this->addColumn('{{%contract}}', 'per_occurence_initial_fee', $this->float());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%provider}}', 'per_occurence_initial_fee', );
        $this->dropColumn('{{%provider}}', 'per_occurence_follow_up_fee');
        $this->dropColumn('{{%provider}}', 'np_supervision_fee');
        $this->dropColumn('{{%provider}}', 'per_day_fee');

        $this->dropColumn('{{%contract}}', 'per_occurence_initial_fee');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240902_142402_add_ratecolunms_in_provider_n_contract_tables cannot be reverted.\n";

        return false;
    }
    */
}
