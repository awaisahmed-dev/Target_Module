<?php

use yii\db\Migration;

/**
 * Class m250616_181035_add_location_id_to_service_feeback_table
 */
class m250616_181035_add_location_id_to_service_feeback_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->addColumn('service_feedback', 'location_id', $this->integer(11)->null());
         $this->addColumn('service_feedback', 'duration', $this->float()->null());
         $this->addColumn('service_feedback', 'no_show_new', $this->integer(11)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250616_181035_add_location_id_to_service_feeback_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250616_181035_add_location_id_to_service_feeback_table cannot be reverted.\n";

        return false;
    }
    */
}
