<?php

use yii\db\Migration;

/**
 * Class m241219_101736_change_start_date_and_end_date_to_integer
 */
class m241219_101736_change_start_date_and_end_date_to_integer extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%contract}}', 'start_date', $this->integer());
        $this->alterColumn('{{%contract}}', 'end_date', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%contract}}', 'start_date', $this->date());
        $this->alterColumn('{{%contract}}', 'end_date', $this->date());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241219_101736_change_start_date_and_end_date_to_integer cannot be reverted.\n";

        return false;
    }
    */
}
