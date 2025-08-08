<?php

namespace backend\modules\UserManagement\models;

use trntv\filekit\behaviors\UploadBehavior;
use backend\modules\UserManagement\models\iUser as User ;
use Yii;
use yii\db\ActiveRecord;
use app\models\State;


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
            [['user_id', 'firstname', 'lastname'], 'required'],
            [['state_id'], 'integer'],
        //     ['date_of_birth', 'required'],
        // ['date_of_birth', 'date', 'format' => 'php:Y-m-d'],
            
            [['firstname', 'lastname'], 'required', 'on' => 'create_provider'],
            [['firstname', 'lastname', 'email_alternate',], 'string', 'max' => 40],
            [['user_id', 'gender', ], 'integer'],
            [['gender'], 'in', 'range' => [NULL, self::GENDER_FEMALE, self::GENDER_MALE]],
            [['full_name'], 'string', 'max' => 50 ],
            [[  'middlename', 'surname', 'father_name', 'mother_name', 
                'date_of_birth', 'CNIC', 'nationality', 'passport_number', 'domicile',  
                'job_title', 'join_date', 'last_date', 'is_working', 'disablity',  
                'social_activity', 'languages', 'phone','fax', 'visit_abroad', 
                'npi_number', 'dmv_state', 'dl_expiration', 'cv_uploaded', 'cv_date', 'npdb_reviewed', 'npdb_date', 'cme_60_day',
                'cahq_number', 'cahq_username', 'cahq_password', 'pecos_login', 'pecos_password', 
            ], 'string', 'max' => 15],
            [['firstname', 'middlename', 'lastname' , 'address', 'medical_concern','emergency_contact', 'cell_number', 'information',
             'avatar_path', 'avatar_base_url', 'work_at', 'qualification', 'profession',], 'string', 'max' => 255],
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
            'medical_concern' => Yii::t('common', 'DBA'),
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
            'cahq_number' => "CAQH Number",
            'cahq_username' => "CAQH Username",
            'cahq_password' => "CAQH Password",
            'pecos_login' => "PECOS Login",
            'pecos_password' => "PECOS Password",
            'state_id'=> "State",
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

    public function getStates()
{
    return State::getStateList(); 
}
public function getState()
{
    return $this->hasOne(State::class, ['id' => 'state_id']);
}

public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        if (!empty($this->date_of_birth)) {
            // Convert MM/DD/YYYY to YYYY-MM-DD for database
            $this->date_of_birth = date('Y-m-d', strtotime($this->date_of_birth));
        }

        $this->full_name = $this->firstname . ',' . $this->lastname;
        if ($this->surname) {
            $this->full_name .= ', ' . $this->surname;
        }
        return true;
    }
    return false;
}

public function afterFind()
{
    parent::afterFind();
    if (!empty($this->date_of_birth)) {
        // Convert from YYYY-MM-DD to MM/DD/YYYY
        // $this->date_of_birth = date('m-d-Y', strtotime($this->date_of_birth));
    }
}



    
}