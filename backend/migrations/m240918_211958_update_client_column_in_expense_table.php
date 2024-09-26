<?php

use yii\db\Migration;

/**
 * Class m240918_211958_update_client_column_in_expense_table
 */
class m240918_211958_update_client_column_in_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
// Rename the column to `client_id` if not already done
if ($this->db->getTableSchema('{{%expense}}', true)->getColumn('client') !== null) {
    $this->renameColumn('{{%expense}}', 'client', 'client_id');
}

// Change the column type to integer
$this->alterColumn('{{%expense}}', 'client_id', $this->integer()->notNull());

// Add the foreign key constraint
$this->addForeignKey(
    'fk-expense-client_id',    // Foreign key name
    '{{%expense}}',            // Table with foreign key
    'client_id',               // Foreign key column
    '{{%client}}',             // Referenced table
    'id',                      // Referenced column
    'CASCADE',                 // On delete
    'CASCADE'                  // On update
);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        this->dropForeignKey(
            'fk-expense-client_id',    // Foreign key name
            '{{%expense}}'             // Table with foreign key
        );

        // Rename the column back to `client`
        $this->renameColumn('{{%expense}}', 'client_id', 'client');
        
        // Optionally revert the column type change
        $this->alterColumn('{{%expense}}', 'client', $this->string(255)->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240918_211958_update_client_column_in_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
