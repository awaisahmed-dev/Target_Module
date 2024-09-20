<?php

use yii\db\Migration;

/**
 * Class m240920_181246_update_location_table
 */
class m240920_181246_update_location_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%location}}', 'per_hour_charge', $this->float());  
        $this->addColumn('{{%location}}', 'monthly_charge', $this->float());
        $this->addColumn('{{%location}}', 'fix_charge', $this->float());
        $this->addColumn('{{%location}}', 'phone', $this->string());
        $this->addColumn('{{%location}}', 'website', $this->string());
        $this->addColumn('{{%location}}', 'address', $this->text());
        $this->addColumn('{{%location}}', 'city', $this->string());
        $this->addColumn('{{%location}}', 'postal_code', $this->string());
        $this->addColumn('{{%location}}', 'state', $this->string());
        $this->addColumn('{{%location}}', 'county', $this->string());
        $this->addColumn('{{%location}}', 'type', $this->string());
        $this->addColumn('{{%location}}', 'dmh_level', $this->string());
        $this->addColumn('{{%location}}', 'clinic_license', $this->string());
        $this->addColumn('{{%location}}', 'dea_status', $this->string());
        $this->addColumn('{{%location}}', 'schedule_II_IV', $this->string());
        $this->addColumn('{{%location}}', 'emr', $this->string());
        $this->addColumn('{{%location}}', 'emr_staff_id', $this->string());
        $this->addColumn('{{%location}}', 'camera_ext', $this->string());
        $this->addColumn('{{%location}}', 'polycom_ip_address', $this->string());
        $this->addColumn('{{%location}}', 'ma_user_id', $this->integer());
        $this->addColumn('{{%location}}', 'client_user_id', $this->integer());

        // Add additional fields to location table
        $this->addColumn('{{%location}}', 'fax', $this->string());
        $this->addColumn('{{%location}}', 'per_pt', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%location}}', 'per_hour_charge');
        $this->dropColumn('{{%location}}', 'monthly_charge');
        $this->dropColumn('{{%location}}', 'fix_charge');
        $this->dropColumn('{{%location}}', 'phone');
        $this->dropColumn('{{%location}}', 'website');
        $this->dropColumn('{{%location}}', 'address');
        $this->dropColumn('{{%location}}', 'city');
        $this->dropColumn('{{%location}}', 'postal_code');
        $this->dropColumn('{{%location}}', 'state');
        $this->dropColumn('{{%location}}', 'county');
        $this->dropColumn('{{%location}}', 'type');
        $this->dropColumn('{{%location}}', 'dmh_level');
        $this->dropColumn('{{%location}}', 'clinic_license');
        $this->dropColumn('{{%location}}', 'dea_status');
        $this->dropColumn('{{%location}}', 'schedule_II_IV');
        $this->dropColumn('{{%location}}', 'emr');
        $this->dropColumn('{{%location}}', 'emr_staff_id');
        $this->dropColumn('{{%location}}', 'camera_ext');
        $this->dropColumn('{{%location}}', 'polycom_ip_address');
        $this->dropColumn('{{%location}}', 'ma_user_id');
        $this->dropColumn('{{%location}}', 'client_user_id');

        // Drop additional fields
        $this->dropColumn('{{%location}}', 'fax');
        $this->dropColumn('{{%location}}', 'per_pt');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240920_181246_update_location_table cannot be reverted.\n";

        return false;
    }
    */
}
