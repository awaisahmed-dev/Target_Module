<?php

use yii\db\Migration;

/**
 * Class m241023_194035_insert_data_into_states_table
 */
class m241023_194035_insert_data_into_states_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->batchInsert('states', ['id', 'state_name', 'state_abbreviation', 'country', 'created_by', 'created_at', 'updated_by', 'updated_at', 'country_id', 'status'], [
            [1, 'Alabama', 'AL', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [2, 'Alaska', 'AK', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [3, 'Arizona', 'AZ', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [4, 'Arkansas', 'AR', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [5, 'California', 'CA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [6, 'Colorado', 'CO', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [7, 'Connecticut', 'CT', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [8, 'Delaware', 'DE', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [9, 'Florida', 'FL', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [10, 'Georgia', 'GA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [11, 'Hawaii', 'HI', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [12, 'Idaho', 'ID', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [13, 'Illinois', 'IL', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [14, 'Indiana', 'IN', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [15, 'Iowa', 'IA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [16, 'Kansas', 'KS', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [17, 'Kentucky', 'KY', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [18, 'Louisiana', 'LA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [19, 'Maine', 'ME', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [20, 'Maryland', 'MD', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [21, 'Massachusetts', 'MA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [22, 'Michigan', 'MI', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [23, 'Minnesota', 'MN', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [24, 'Mississippi', 'MS', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [25, 'Missouri', 'MO', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [26, 'Montana', 'MT', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [27, 'Nebraska', 'NE', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [28, 'Nevada', 'NV', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [29, 'New Hampshire', 'NH', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [30, 'New Jersey', 'NJ', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [31, 'New Mexico', 'NM', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [32, 'New York', 'NY', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [33, 'North Carolina', 'NC', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [34, 'North Dakota', 'ND', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [35, 'Ohio', 'OH', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [36, 'Oklahoma', 'OK', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [37, 'Oregon', 'OR', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [38, 'Pennsylvania', 'PA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [39, 'Rhode Island', 'RI', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [40, 'South Carolina', 'SC', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [41, 'South Dakota', 'SD', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [42, 'Tennessee', 'TN', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [43, 'Texas', 'TX', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [44, 'Utah', 'UT', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [45, 'Vermont', 'VT', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [46, 'Virginia', 'VA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [47, 'Washington', 'WA', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [48, 'West Virginia', 'WV', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
            [49, 'Wisconsin', 'WI', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
          
          [50, 'Wyoming', 'WY', 'United States', 1, date('Y-m-d H:i:s'), 1, date('Y-m-d H:i:s'), 1, 'active'],
        ]);
        }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('states', ['id' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50]]);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241023_194035_insert_data_into_states_table cannot be reverted.\n";

        return false;
    }
    */
}
