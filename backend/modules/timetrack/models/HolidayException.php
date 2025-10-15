<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\Organization;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use app\models\State;

class HolidayException extends \yii\db\ActiveRecord
{
    const ENTITY_STATE = 'state';
    const ENTITY_CLIENT = 'client';
    const ENTITY_LOCATION = 'location';
    const ENTITY_PROVIDER = 'provider';

    public static function tableName()
    {
        return 'holiday_exception';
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
            [['holiday_id', 'entity_type'], 'required'],
            [['holiday_id', 'state_id', 'client_id', 'location_id', 'provider_id', 'organization_id', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['entity_type'], 'string', 'max' => 50],
            [['entity_type'], 'in', 'range' => [self::ENTITY_STATE, self::ENTITY_CLIENT, self::ENTITY_LOCATION, self::ENTITY_PROVIDER]],
            [['holiday_id'], 'exist', 'skipOnError' => true, 'targetClass' => Holiday::className(), 'targetAttribute' => ['holiday_id' => 'id']],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            [['location_id'], 'exist', 'skipOnError' => true, 'targetClass' => Location::className(), 'targetAttribute' => ['location_id' => 'id']],
            [['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
            [['state_id'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_id' => 'id']],
            [['entity_type'], 'validateEntityId'],
        ];
    }

    public function validateEntityId($attribute, $params)
    {
        $entityField = $this->entity_type . '_id';
        
        if (empty($this->$entityField)) {
            $this->addError($entityField, 'Entity ID is required based on selected entity type.');
        }
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'holiday_id' => 'Holiday',
            'state_id' => 'State',
            'client_id' => 'Client',
            'location_id' => 'Location',
            'provider_id' => 'Provider',
            'entity_type' => 'Entity Type',
            'organization_id' => 'Organization',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getHoliday()
    {
        return $this->hasOne(Holiday::className(), ['id' => 'holiday_id']);
    }

    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }

    public function getLocation()
    {
        return $this->hasOne(Location::className(), ['id' => 'location_id']);
    }

    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'provider_id']);
    }

    public function getState()
    {
        return $this->hasOne(State::className(), ['id' => 'state_id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (empty($this->organization_id) && $insert) {
                $this->organization_id = Yii::$app->user->identity->organization_id ?? null;
            }
            return true;
        }
        return false;
    }

    public static function getEntityTypes()
    {
        return [
            self::ENTITY_STATE => 'State',
            self::ENTITY_CLIENT => 'Client Group',
            self::ENTITY_LOCATION => 'Location',
            self::ENTITY_PROVIDER => 'Provider',
        ];
    }

    public function getEntityName()
    {
        switch ($this->entity_type) {
            case self::ENTITY_STATE:
                return $this->state ? $this->state->state_name : '';
            case self::ENTITY_CLIENT:
                return $this->client ? $this->client->title : '';
            case self::ENTITY_LOCATION:
                return $this->location ? $this->location->name : '';
            case self::ENTITY_PROVIDER:
                return $this->provider ? $this->provider->title : '';
            default:
                return '';
        }
    }
}