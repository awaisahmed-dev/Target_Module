<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\Organization;
use app\models\State;

class Holiday extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public static function tableName()
    {
        return 'holiday';
    }


    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['name', 'date'], 'required'],
            [['organization_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['repeat_yearly'], 'boolean'],
            [['name'], 'string', 'max' => 255],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Holiday Name',
            'date' => 'Date',
            'repeat_yearly' => 'Repeat Yearly',
            'organization_id' => 'Organization',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    public function getHolidayExceptions()
    {
        return $this->hasMany(HolidayException::className(), ['holiday_id' => 'id']);
    }

    public static function find()
    {
        return new \backend\modules\timetrack\models\query\HolidayQuery(get_called_class());
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (empty($this->organization_id) && $insert) {
                $organizationId = null;

                if (Yii::$app->user->identity && isset(Yii::$app->user->identity->organization_id)) {
                    $organizationId = Yii::$app->user->identity->organization_id;
                } elseif (Yii::$app->user->identity && method_exists(Yii::$app->user->identity, 'getOrganizationId')) {
                    $organizationId = Yii::$app->user->identity->getOrganizationId();
                } else {
                    $user = Yii::$app->user->identity;
                    if ($user && isset($user->organization_id)) {
                        $organizationId = $user->organization_id;
                    }
                }
                
                $this->organization_id = $organizationId;
            }
            if (empty($this->status) && $insert) {
                $this->status = self::STATUS_ACTIVE;
            }
            return true;
        }
        return false;
    }

    public function isHolidayForEntity($entityType, $entityId, $organizationId = null)
    {
        if (!$organizationId) {
            $organizationId = $this->organization_id;
        }

        $exception = HolidayException::find()
            ->where(['holiday_id' => $this->id])
            ->andWhere(['entity_type' => $entityType])
            ->andWhere(["{$entityType}_id" => $entityId])
            ->andWhere(['organization_id' => $organizationId])
            ->exists();

        return !$exception;
    }

    public static function isDateHoliday($date, $organizationId = null, $entityType = null, $entityId = null)
    {
        if (!$organizationId) {
            $organizationId = Yii::$app->user->organization->id ?? null;
        }

        return self::find()->isHoliday($date, $organizationId, $entityType, $entityId);
    }

    public function getStatusText()
    {
        return $this->status == self::STATUS_ACTIVE ? 'Active' : 'Inactive';
    }

    public static function getStatusOptions()
    {
        return [
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_ACTIVE => 'Active',
        ];
    }
}