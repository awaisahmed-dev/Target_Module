<?php

use yii\db\Migration;

/**
 * Class m250717_175555_update_
 */
class m250717_175555_update_profile extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('user_profile', 'qualification', $this->string(255));
        $this->alterColumn('user_profile', 'work_at', $this->string(255));
        $this->alterColumn('user_profile', 'profession', $this->string(255));


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->alterColumn('user_profile', 'qualification', $this->string(15));
       $this->alterColumn('user_profile', 'work_at', $this->string(15));
       $this->alterColumn('user_profile', 'profession', $this->string(15));

        
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250717_175555_update_ cannot be reverted.\n";

        return false;
    }
    */
}
