<?php

use yii\db\Migration;

/**
 * Class m241126_122459_add_parent_id_to_timeline_event_table
 */
class m241126_122459_add_parent_id_to_timeline_event_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%timeline_event}}', 'parent_id', $this->integer()->null());

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%timeline_event}}', 'parent_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241126_122459_add_parent_id_to_timeline_event_table cannot be reverted.\n";

        return false;
    }
    */
}
