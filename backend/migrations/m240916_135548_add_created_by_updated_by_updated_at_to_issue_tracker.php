<?php

use yii\db\Migration;

/**
 * Class m240916_135548_add_created_by_updated_by_updated_at_to_issue_tracker
 */
class m240916_135548_add_created_by_updated_by_updated_at_to_issue_tracker extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('issue_tracker', 'created_by', $this->integer());
        $this->addColumn('issue_tracker', 'updated_by', $this->integer());
        $this->addColumn('issue_tracker', 'updated_at', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240916_135548_add_created_by_updated_by_updated_at_to_issue_tracker cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240916_135548_add_created_by_updated_by_updated_at_to_issue_tracker cannot be reverted.\n";

        return false;
    }
    */
}
