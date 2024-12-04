<?php

use yii\db\Migration;

/**
 * Class m241204_142455_add_organization_id_to_issue_tracker_table
 */
class m241204_142455_add_organization_id_to_issue_tracker_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->addColumn('{{%issue_tracker}}', 'organization_id', $this->integer(11)->notNull()->after('id'));
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropColumn('{{%issue_tracker}}', 'organization_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241204_142455_add_organization_id_to_issue_tracker_table cannot be reverted.\n";

        return false;
    }
    */
}
