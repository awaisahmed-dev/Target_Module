<?php

use yii\db\Migration;

/**
 * Class m260217_115330_add_inpersonfee_to_rate_card_table
 */
class m260217_115330_add_inpersonfee_to_rate_card_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {   
        $this->addColumn('{{%rate_card}}', 'in_person_rate', $this->float()->defaultValue(0));
        $this->addColumn('{{%contract}}', 'provider_rate_card_id', $this->integer());
        $this->addColumn('{{%contract}}', 'client_rate_card_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%rate_card}}', 'in_person_rate');
        $this->dropColumn('{{%contract}}', 'provider_rate_card_id');
        $this->dropColumn('{{%contract}}', 'client_rate_card_id');

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260217_115330_add_inpersonfee_to_rate_card_table cannot be reverted.\n";

        return false;
    }
    */
}
