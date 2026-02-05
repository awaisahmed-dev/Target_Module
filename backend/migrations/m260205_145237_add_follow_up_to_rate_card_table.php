<?php

use yii\db\Migration;

/**
 * Class m260205_145237_add_follow_up_to_rate_card_table
 */
class m260205_145237_add_follow_up_to_rate_card_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%rate_card}}', 'follow_up_rate', $this->float()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%rate_card}}', 'follow_up_rate');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260205_145237_add_follow_up_to_rate_card_table cannot be reverted.\n";

        return false;
    }
    */
}
