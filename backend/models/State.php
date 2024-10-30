<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "states".
 *
 * @property int $id
 * @property string $state_name
 * @property string $state_abbreviation
 * @property string $country
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class State extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'states';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['state_name', 'state_abbreviation', 'country'], 'required'],
            [['created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['state_name', 'country'], 'string', 'max' => 255],
            [['state_abbreviation'], 'string', 'max' => 3],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'state_name' => 'State Name',
            'state_abbreviation' => 'State Abbreviation',
            'country' => 'Country',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    // models/State.php
// In app\models\State.php
public static function getStateList()
{
    // Create an array with state name and abbreviation
    $states = self::find()->all();
    $stateList = [];
    
    foreach ($states as $state) {
        $stateList[$state->id] = "{$state->state_abbreviation} - {$state->state_name} ";
    }

    return $stateList;
}
public function __toString()
    {
        return "State ID: {$this->id}, Name: {$this->state_name}";
    }



}
