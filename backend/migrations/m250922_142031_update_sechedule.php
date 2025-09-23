<?php

use yii\db\Migration;

/**
 * Class m250922_142031_update_sechedule
 */
class m250922_142031_update_sechedule extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('schedule', 'recurrence_interval', $this->string(40));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('schedule', 'recurrence_interval');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250922_142031_update_sechedule cannot be reverted.\n";

        return false;
    }
    */
}
