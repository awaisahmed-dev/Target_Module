<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%provider}}`.
 */
class m241007_173254_add_student_supervision_and_in_person_columns_to_provider_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('provider', 'student_supervision_wk', $this->float()->null());
        $this->addColumn('provider', 'in_person', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('provider', 'student_supervision_wk');
        $this->dropColumn('provider', 'in_person');
    }
}
