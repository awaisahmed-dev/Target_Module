<?php

use yii\db\Migration;

/**
 * Handles adding approval fields to table `{{%expense}}`.
 */
class m251024_000000_add_approval_fields_to_expense_table extends Migration
{
	/** {@inheritdoc} */
	public function safeUp()
	{
		$this->addColumn('{{%expense}}', 'is_approved', $this->integer()->defaultValue(0));
		$this->addColumn('{{%expense}}', 'approval_date', $this->dateTime()->null());
		$this->addColumn('{{%expense}}', 'approved_by', $this->integer()->null());

		// add index and foreign key for approved_by if user table exists
		if ($this->db->schema->getTableSchema('{{%user}}', true)) {
			$this->createIndex('idx-expense-approved_by', '{{%expense}}', 'approved_by');
			$this->addForeignKey('fk-expense-approved_by-user-id', '{{%expense}}', 'approved_by', '{{%user}}', 'id', 'SET NULL', 'CASCADE');
		}
	}

	/** {@inheritdoc} */
	public function safeDown()
	{
		if ($this->db->schema->getTableSchema('{{%user}}', true)) {
			$this->dropForeignKey('fk-expense-approved_by-user-id', '{{%expense}}');
			$this->dropIndex('idx-expense-approved_by', '{{%expense}}');
		}

		$this->dropColumn('{{%expense}}', 'approved_by');
		$this->dropColumn('{{%expense}}', 'approval_date');
		$this->dropColumn('{{%expense}}', 'is_approved');
	}
}
