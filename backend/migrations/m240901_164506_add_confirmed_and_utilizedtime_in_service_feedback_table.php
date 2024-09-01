<?php

use yii\db\Migration;

/**
 * Class m240901_164506_add_confirmed_and_utilizedtime_in_service_feedback_table
 */
class m240901_164506_add_confirmed_and_utilizedtime_in_service_feedback_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%service_feedback}}', 'canceled_patients', $this->integer());
        $this->addColumn('{{%service_feedback}}', 'unutilized_time', $this->float());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%service_feedback}}', 'canceled_patients');
        $this->dropColumn('{{%service_feedback}}', 'unutilized_time');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240901_164506_add_confirmed_and_utilizedtime_in_service_feedback_table cannot be reverted.\n";

        return false;
    }
    */
}
