<?php

namespace backend\modules\general_options\models;

use Yii;
use backend\modules\timetrack\models\Organization;
/**
 * This is the model class for table "location".
 *
 * @property int $id
 * @property int $ organization_id
 * @property string|null $name
 * @property string|null $details
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Organization $organization
 * @property TimeEntry[] $timeEntries
 */
class Location extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'location';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[' organization_id'], 'required'],
            [[' organization_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details'], 'string'],
            [['name'], 'string', 'max' => 255],
            [[' organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => [' organization_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            ' organization_id' => 'Organization ID',
            'name' => 'Name',
            'details' => 'Details',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Organization]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\OrganizationQuery
     */
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => ' organization_id']);
    }

    /**
     * Gets query for [[TimeEntries]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\TimeEntryQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['location_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\query\LocationQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\general_options\models\query\LocationQuery(get_called_class());
    }
}
