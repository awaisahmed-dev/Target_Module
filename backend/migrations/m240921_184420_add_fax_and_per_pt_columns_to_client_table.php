<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%client}}`.
 */
class m240921_184420_add_fax_and_per_pt_columns_to_client_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client}}', 'fax', $this->string()->null());
        $this->addColumn('{{%client}}', 'per_pt', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%client}}', 'fax');
        $this->dropColumn('{{%client}}', 'per_pt');
    }
}
