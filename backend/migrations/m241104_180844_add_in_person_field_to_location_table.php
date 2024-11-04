<?php

use yii\db\Migration;

/**
 * Class m241104_180844_add_in_person_field_to_location_table
 */
class m241104_180844_add_in_person_field_to_location_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%location}}', 'in_person', $this->float());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%location}}', 'in_person');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241104_180844_add_in_person_field_to_location_table cannot be reverted.\n";

        return false;
    }
    */
}
