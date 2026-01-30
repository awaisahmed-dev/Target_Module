<?php

namespace backend\modules\timetrack\models;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use app\models\State;
use Yii;

/**
 * This is the model class for table "credentials".
 *
 * @property int $id
 * @property int $organization_id
 * @property int $provider_id
 * @property string|null $medical_license
 * @property string|null $medical_license_expiration_date
 * @property string|null $medical_license_issuance_date
 * @property string|null $dea_number
 * @property string|null $dea_expiration_date
 * @property string|null $malpractice_insurance
 * @property string|null $malpractice_expiration_date
 * @property string|null $credentialing
 * @property string|null $pave_username
 * @property string|null $pave_password
 *
 * @property Organization $organization
 * @property Provider $provider
 */
class Credentials extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'credentials';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['provider_id', 'state', 'medical_license'], 'required'],
            [['organization_id', 'provider_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['medical_license_expiration_date', 'medical_license_issuance_date', 'dea_expiration_date', 'malpractice_expiration_date'], 'safe'],
            [[ 'medical_license', 'dea_number', 'malpractice_insurance', 'credentialing', 'pave_username', 'pave_password'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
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
            'provider_id' => 'Provider ID',
            'medical_license' => 'Medical License',
            'medical_license_expiration_date' => 'Medical License Expiration ',
            'medical_license_issuance_date' => 'Medical License Issuance ',
            'dea_number' => 'DEA Number',
            'dea_expiration_date' => 'DEA Expiration ',
            'malpractice_insurance' => 'Malpractice Insurance',
            'malpractice_expiration_date' => 'Malpractice Expiration ',
            'credentialing' => 'Credentialing',
            'pave_username' => ' Medicaid /PAVE Username',
            'pave_password' => ' Medicaid /PAVE Password',
            'provider_id' =>'Provider'
        ];
    }

    /**
     * Gets query for [[Organization]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\OrganizationQuery
     */
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    /**
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ProviderQuery
     */
    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'provider_id']);
    }
    public function getStates()
{
    return State::getStateList(); 
}
public function getState()
{
    return $this->hasOne(State::class, ['id' => 'state']);
}
public function getStateName()
    {
        $state = State::findOne($this->state); // Assuming `state` holds the state_id
        return $state ? $state->state_name : '(Not Set)';
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\CredentialsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\CredentialsQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
        }

        return parent::beforeSave($insert);
    }
}
