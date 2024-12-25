<?php

use yii\db\Migration;

/**
 * Class m241219_103637_revert_start_date_end_date_to_date
 */
class m241219_103637_revert_start_date_end_date_to_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%contract}}', 'start_date', $this->date());
        $this->alterColumn('{{%contract}}', 'end_date', $this->date());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%contract}}', 'start_date', $this->integer());
        $this->alterColumn('{{%contract}}', 'end_date', $this->integer());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241219_103637_revert_start_date_end_date_to_date cannot be reverted.\n";

        return false;
    }
    */
}
