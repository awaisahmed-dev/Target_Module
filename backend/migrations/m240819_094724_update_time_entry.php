<?php

use yii\db\Migration;

/**
 * Class m240819_094724_update_time_entry
 */
class m240819_094724_update_time_entry extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%time_entry}}', 'service_id', $this->integer());
        $this->addColumn('{{%time_entry}}', 'location_id', $this->integer());
        $this->addColumn('{{%time_entry}}', 'per_hour_rate', $this->float());
        $this->addColumn('{{%time_entry}}', 'addon_sum', $this->float());
        $this->addColumn('{{%time_entry}}', 'total_fee', $this->float());
        $this->addColumn('{{%time_entry}}', 'currency', $this->string());
        $this->addColumn('{{%time_entry}}', 'duration', $this->float());
        $this->addColumn('{{%time_entry}}', 'reason_for_change', $this->integer());
        $this->addColumn('{{%time_entry}}', 'remarks', $this->text());
        $this->addColumn('{{%time_entry}}', 'feedback', $this->text());
        $this->addColumn('{{%time_entry}}', 'rate', $this->float());
        $this->addColumn('{{%time_entry}}', 'is_private', $this->integer());
        $this->addColumn('{{%time_entry}}', 'is_approved', $this->integer());
        $this->addColumn('{{%time_entry}}', 'approval_date', $this->date());
        $this->addColumn('{{%time_entry}}', 'approved_by', $this->integer());

        // creates index for column `service_id`
        $this->createIndex(
            '{{%idx-time_entry-service_id}}',
            '{{%time_entry}}',
            'service_id'
        );
        // creates index for column `location_id`
        $this->createIndex(
            '{{%idx-time_entry-location_id}}',
            '{{%time_entry}}',
            'location_id'
        );

        // add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-time_entry-service_id}}',
            '{{%time_entry}}',
            'service_id',
            '{{%service}}',
            'id',
            'CASCADE'
        );
        // add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-location-service_id}}',
            '{{%time_entry}}',
            'location_id',
            '{{%location}}',
            'id',
            'CASCADE'
        );
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%time_entry}}', 'service_id');
        $this->dropColumn('{{%time_entry}}', 'location_id');
        $this->dropColumn('{{%time_entry}}', 'per_hour_rate');
        $this->dropColumn('{{%time_entry}}', 'addon_sum');
        $this->dropColumn('{{%time_entry}}', 'total_fee');
        $this->dropColumn('{{%time_entry}}', 'currency');
        $this->dropColumn('{{%time_entry}}', 'duration');
        $this->dropColumn('{{%time_entry}}', 'remarks');
        $this->dropColumn('{{%time_entry}}', 'feedback');
        $this->dropColumn('{{%time_entry}}', 'rate');
        $this->dropColumn('{{%time_entry}}', 'is_private');
        $this->dropColumn('{{%time_entry}}', 'is_approved');
        $this->dropColumn('{{%time_entry}}', 'approval_date');
        $this->dropColumn('{{%time_entry}}', 'approved_by');

        // drops index for column `service_id`
        $this->dropIndex(
            '{{%idx-time_entry-service_id}}',
            '{{%time_entry}}'
        );

        // drops foreign key for table `{{%service}}`
        $this->dropForeignKey(
            '{{%fk-time_entry-service_id}}',
            '{{%time_entry}}'
        );
        
        // drops index for column `location_id`
        $this->dropIndex(
            '{{%idx-time_entry-location_id}}',
            '{{%time_entry}}'
        );

        // drops foreign key for table `{{%location}}`
        $this->dropForeignKey(
            '{{%fk-time_entry-location_id}}',
            '{{%time_entry}}'
        );
        
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240819_094724_update_time_entry cannot be reverted.\n";

        return false;
    }
    */
}
