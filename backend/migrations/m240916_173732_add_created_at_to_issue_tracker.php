<?php

use yii\db\Migration;

/**
 * Class m240916_173732_add_created_at_to_issue_tracker
 */
class m240916_173732_add_created_at_to_issue_tracker extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('issue_tracker', 'created_at', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('issue_tracker', 'created_at');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240916_173732_add_created_at_to_issue_tracker cannot be reverted.\n";

        return false;
    }
    */
}
