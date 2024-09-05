<?php

use yii\db\Migration;

/**
 * Class m240905_105726_add_details_in_client_table
 */
class m240905_105726_add_details_in_client_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client}}', 'phone', $this->string());
        $this->addColumn('{{%client}}', 'website', $this->string());
        $this->addColumn('{{%client}}', 'address', $this->text());
        $this->addColumn('{{%client}}', 'city', $this->string());
        $this->addColumn('{{%client}}', 'postal_code', $this->string());
        $this->addColumn('{{%client}}', 'state', $this->string());
        $this->addColumn('{{%client}}', 'county', $this->string());
        $this->addColumn('{{%client}}', 'type', $this->string());
        $this->addColumn('{{%client}}', 'dmh_level', $this->string());
        $this->addColumn('{{%client}}', 'clinic_license', $this->string());
        $this->addColumn('{{%client}}', 'dea_status', $this->string());
        $this->addColumn('{{%client}}', 'schedule_II_IV', $this->string());
        
        $this->addColumn('{{%client}}', 'emr', $this->string());
        $this->addColumn('{{%client}}', 'emr_staff_id', $this->string());
        $this->addColumn('{{%client}}', 'camera_ext', $this->string());
        $this->addColumn('{{%client}}', 'polycom_ip_address', $this->string());


        $this->addColumn('{{%client}}', 'ma_user_id', $this->integer());
        $this->addColumn('{{%client}}', 'client_user_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%client}}', 'phone');
        $this->dropColumn('{{%client}}', 'website');
        $this->dropColumn('{{%client}}', 'address');
        $this->dropColumn('{{%client}}', 'city');
        $this->dropColumn('{{%client}}', 'postal_code');
        $this->dropColumn('{{%client}}', 'state');
        $this->dropColumn('{{%client}}', 'county');
        $this->dropColumn('{{%client}}', 'type');
        $this->dropColumn('{{%client}}', 'dmh_level');
        $this->dropColumn('{{%client}}', 'clinic_license');
        $this->dropColumn('{{%client}}', 'dea_status');
        $this->dropColumn('{{%client}}', 'schedule_II_IV');
        
        $this->dropColumn('{{%client}}', 'emr');
        $this->dropColumn('{{%client}}', 'emr_staff_id');
        $this->dropColumn('{{%client}}', 'camera_ext');
        $this->dropColumn('{{%client}}', 'polycom_ip_address');


        $this->dropColumn('{{%client}}', 'ma_user_id');
        $this->dropColumn('{{%client}}', 'client_user_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240905_105726_add_details_in_client_table cannot be reverted.\n";

        return false;
    }
    */
}
