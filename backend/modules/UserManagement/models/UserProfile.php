<?php

namespace backend\modules\UserManagement\models;

use trntv\filekit\behaviors\UploadBehavior;
use backend\modules\UserManagement\models\iUser as User ;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "user_profile".
 *
 * @property integer $user_id
 * @property integer $locale
 * @property string $firstname
 * @property string $middlename
 * @property string $lastname
 * @property string $picture
 * @property string $avatar
 * @property string $avatar_path
 * @property string $avatar_base_url
 * @property integer $gender
 *
 * @property User $user
 */
class UserProfile extends ActiveRecord
{
    const GENDER_MALE = 1;
    const GENDER_FEMALE = 2;

    /**
     * @var
     */
    public $picture;

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'picture' => [
                'class' => UploadBehavior::className(),
                'attribute' => 'picture',
                'pathAttribute' => 'avatar_path',
                'baseUrlAttribute' => 'avatar_base_url'
            ]
        ];
    }


    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%user_profile}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['firstname', 'lastname'], 'required', 'on' => 'create_provider'],
            [['user_id', 'gender', ], 'integer'],
            [['gender'], 'in', 'range' => [NULL, self::GENDER_FEMALE, self::GENDER_MALE]],
            [['full_name'], 'string', 'max' => 50 ],
            [[ 'firstname', 'middlename', 'lastname', 'surname', 'father_name', 'mother_name', 'email_alternate',
                'date_of_birth', 'CNIC', 'nationality', 'passport_number', 'domicile',  'qualification', 'profession',
                'job_title', 'join_date', 'last_date', 'is_working', 'disablity', 'medical_concern', 
                'social_activity', 'languages', 'phone', 'visit_abroad', 'work_at',
                'npi_number', 'dmv_state', 'dl_expiration', 'cv_uploaded', 'cv_date', 'npdb_reviewed', 'npdb_date', 'cme_60_day',
                'cahq_number', 'cahq_username', 'cahq_password', 'pecos_login', 'pecos_password', 
            ], 'string', 'max' => 15],
            [['firstname', 'middlename', 'lastname' , 'address', 'emergency_contact', 'cell_number', 'information', 'avatar_path', 'avatar_base_url'], 'string', 'max' => 255],
            ['locale', 'default', 'value' => Yii::$app->language],
            ['locale', 'in', 'range' => array_keys(Yii::$app->params['availableLocales'])],
            
            ['picture', 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'user_id' => Yii::t('common', 'User ID'),
            'firstname' => Yii::t('common', 'First name'),
            'middlename' => Yii::t('common', 'Middle name'),
            'lastname' => Yii::t('common', 'Last name'),
            'locale' => Yii::t('common', 'Locale'),
            'picture' => Yii::t('common', 'Picture'),
            'gender' => Yii::t('common', 'Gender'),
            'npi_number' => "NPI Number",
            'dmv_state' => "DMV State",
            'dl_expiration' => "DL Expiration",
            'cv_uploaded' => "CV Uploaded",
            'cv_date' => "CV Date",
            'npdb_reviewed' => "NPDB Reviewed",
            'npdb_date' => "NPDB Date",
            'cme_60_day' => "CME 60 Day",
            'cahq_number' => "CAHQ Number",
            'cahq_login' => "CAHQ Login",
            'cahq_password' => "CAHQ Password",
            'pecos_login' => "PECOS Login",
            'pecos_password' => "PECOS Password",
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return null|string
     */
    public function getFullName()
    {
        if ($this->firstname || $this->lastname) {
            // Check if title is available and add it to the full name
            $fullName = implode(' ', array_filter([$this->firstname, $this->lastname]));
    
            if ($this->surname) {
                // Append the title after the full name
                return $fullName . ', ' . $this->surname;
            }
    
            return $fullName;
        }
    
        return null;
    }

    /**
     * @param null $default
     * @return bool|null|string
     */
    public function getAvatar($default = null)
    {
        return $this->avatar_path
            ? Yii::getAlias($this->avatar_base_url . '/' . $this->avatar_path)
            : $default;
    }
    
    public function getCompany() {
        return
                \backend\modules\timetrack\models\Organization::findOne(
        \webvimark\modules\UserManagement\models\User::findOne(Yii::$app->user->id)->organization_id);
    }
    public function getOrganization() {
        return
                $this->getCompany();
    }

    public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
       $this->full_name = $this->getFullName();
        return true;
    }
    return false;
}

}
