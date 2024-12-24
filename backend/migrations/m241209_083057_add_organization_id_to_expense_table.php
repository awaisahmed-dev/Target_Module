<?php

use yii\db\Migration;

/**
 * Class m241209_083057_add_organization_id_to_expense_table
 */
class m241209_083057_add_organization_id_to_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {   $this->execute("SET foreign_key_checks = 0;");
        $this->addColumn('{{%expense}}', 'organization_id', $this->integer()->notNull()->after('id'));

        $this->createIndex(
            '{{%idx-expense-organization_id}}',
            '{{%expense}}',
            'organization_id'
        );
        $this->update('{{%expense}}', ['organization_id' => '15']);

        // Add foreign key
        $this->addForeignKey(
            'fk-expense-organization_id',
            '{{%expense}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        $this->execute("SET foreign_key_checks = 1;");

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-expense-organization_id', '{{%expense}}');
        $this->dropIndex(
            '{{%idx-expense-organization_id}}',
            '{{%expense}}'
        );
        $this->dropColumn('{{%expense}}', 'organization_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241209_083057_add_organization_id_to_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
