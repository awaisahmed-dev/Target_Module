<?php

use yii\db\Migration;

/**
 * Class m240905_164749_add_details_in_profile_table
 */
class m240905_164749_add_details_in_profile_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user_profile}}', 'npi_number', $this->string());
        $this->addColumn('{{%user_profile}}', 'dmv_state', $this->string());
        $this->addColumn('{{%user_profile}}', 'dl_expiration', $this->date());
        $this->addColumn('{{%user_profile}}', 'cv_uploaded', $this->string());
        $this->addColumn('{{%user_profile}}', 'cv_date', $this->date());
        $this->addColumn('{{%user_profile}}', 'npdb_reviewed', $this->string());
        $this->addColumn('{{%user_profile}}', 'npdb_date', $this->date());
        $this->addColumn('{{%user_profile}}', 'cme_60_day', $this->text());
        $this->addColumn('{{%user_profile}}', 'cahq_number', $this->string());
        $this->addColumn('{{%user_profile}}', 'cahq_username', $this->string());
        $this->addColumn('{{%user_profile}}', 'cahq_password', $this->string());
        $this->addColumn('{{%user_profile}}', 'pecos_login', $this->string());
        $this->addColumn('{{%user_profile}}', 'pecos_password', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user_profile}}', 'npi_number');
        $this->dropColumn('{{%user_profile}}', 'dmv_state');
        $this->dropColumn('{{%user_profile}}', 'dl_expiration');
        $this->dropColumn('{{%user_profile}}', 'cv_uploaded');
        $this->dropColumn('{{%user_profile}}', 'cv_date');
        $this->dropColumn('{{%user_profile}}', 'npdb_reviewed');
        $this->dropColumn('{{%user_profile}}', 'npdb_date');
        $this->dropColumn('{{%user_profile}}', 'cme_60_day');
        $this->dropColumn('{{%user_profile}}', 'cahq_number');
        $this->dropColumn('{{%user_profile}}', 'cahq_username');
        $this->dropColumn('{{%user_profile}}', 'cahq_password');
        $this->dropColumn('{{%user_profile}}', 'pecos_login');
        $this->dropColumn('{{%user_profile}}', 'pecos_password');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240905_164749_add_details_in_profile_table cannot be reverted.\n";

        return false;
    }
    */
}
