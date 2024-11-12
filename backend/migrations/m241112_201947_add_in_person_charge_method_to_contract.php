<?php

use yii\db\Migration;

/**
 * Class m241112_201947_add_in_person_charge_method_to_contract
 */
class m241112_201947_add_in_person_charge_method_to_contract extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%contract}}', 'in_person_charge_method', $this->string(20)->notNull()->defaultValue('Internal'));
    }
    

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%contract}}', 'in_person_charge_method');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241112_201947_add_in_person_charge_method_to_contract cannot be reverted.\n";

        return false;
    }
    */
}
