<?php

use yii\db\Migration;

/**
 * Class m240819_094718_update_schedule
 */
class m240819_094718_update_schedule extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%schedule}}', 'service_id', $this->integer());
        $this->addColumn('{{%schedule}}', 'location_id', $this->integer());
        $this->addColumn('{{%schedule}}', 'per_hour_rate', $this->float());
        $this->addColumn('{{%schedule}}', 'max_hours_allowed', $this->integer());
        $this->addColumn('{{%schedule}}', 'instructions', $this->text());
        $this->addColumn('{{%schedule}}', 'schedule_type', $this->integer());

        // creates index for column `service_id`
        $this->createIndex(
            '{{%idx-schedule-service_id}}',
            '{{%schedule}}',
            'service_id'
        );
        // creates index for column `location_id`
        $this->createIndex(
            '{{%idx-service-location_id}}',
            '{{%schedule}}',
            'location_id'
        );

        // add foreign key for table `{{%contract}}`
        $this->addForeignKey(
            '{{%fk-schedule-service_id}}',
            '{{%schedule}}',
            'service_id',
            '{{%service}}',
            'id',
            'CASCADE'
        );
        
        // add foreign key for table `{{%location}}`
        $this->addForeignKey(
            '{{%fk-schedule-location_id}}',
            '{{%schedule}}',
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
        $this->dropColumn('{{%schedule}}', 'service_id');
        $this->dropColumn('{{%schedule}}', 'location_id');
        $this->dropColumn('{{%schedule}}', 'per_hour_rate');
        $this->dropColumn('{{%schedule}}', 'max_hours_allowed');
        $this->dropColumn('{{%schedule}}', 'instructions');
        $this->dropColumn('{{%schedule}}', 'schedule_type');

        // drops index for column `service_id`
        $this->dropIndex(
            '{{%idx-schedule-service_id}}',
            '{{%schedule}}'
        );

        // drops foreign key for table `{{%service}}`
        $this->dropForeignKey(
            '{{%fk-schedule-service_id}}',
            '{{%schedule}}'
        );
        
        // drops index for column `location_id`
        $this->dropIndex(
            '{{%idx-schedule-location_id}}',
            '{{%schedule}}'
        );

        // drops foreign key for table `{{%service}}`
        $this->dropForeignKey(
            '{{%fk-schedule-location_id}}',
            '{{%schedule}}'
        );
        
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240819_094718_update_schedule cannot be reverted.\n";

        return false;
    }
    */
}
