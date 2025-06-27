<?php

namespace backend\modules\general_options\models;

use Yii;
use backend\modules\timetrack\models\Organization;
use backend\modules\timetrack\models\Contract;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
/**
 * This is the model class for table "service".
 *
 * @property int $id
 * @property int $organization_id
 * @property string|null $name
 * @property int|null $category_id
 * @property int|null $type_id
 * @property string|null $details
 * @property float|null $basic_fee
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Contract[] $contracts
 * @property Organization $organization
 * @property TimeEntry[] $timeEntries
 */
class Service extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'service';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['organization_id', 'category_id', 'type_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details'], 'string'],
            [['basic_fee'], 'number'],
            [['name'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];    
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'organization_id' => 'Organization ID',
            'name' => 'Service Name',
            'category_id' => 'Category',
            'type_id' => 'Service Type',
            'details' => 'Details',
            'basic_fee' => 'Basic Fee',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Contracts]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\ContractQuery
     */
    public function getContracts()
    {
        return $this->hasMany(Contract::className(), ['service_id' => 'id']);
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\CategoryQuery
     */
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    /**
     * Gets query for [[Organization]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\OrganizationQuery
     */
    public function getServiceType()
    {
        return $this->hasOne(ServiceType::className(), ['id' => 'type_id']);
    }
    
    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\CategoryQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'category_id']);
    }

    /**
     * Gets query for [[TimeEntries]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\TimeEntryQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['service_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\query\ServiceQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\general_options\models\query\ServiceQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

        }

        return parent::beforeSave($insert);
    }
}
