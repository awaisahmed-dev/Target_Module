<?php

namespace api\modules\v1\resources;

use yii\helpers\Url;
use yii\web\Link;
use yii\web\Linkable;

class Client extends \backend\modules\timetrack\models\Client implements Linkable
{
    public static function tableName()
    {
        return '{{%client}}'; // Adjust this if your table name is different
    }
    public function fields()
    {
        return [
            'id',
            'title',
            'per_hour_charge',
            'monthly_charge',
            'fix_charge',
            'per_pt',
            'updated_at',
            // Add other relevant fields
        ];
    }

    public function extraFields()
    {
        return [
            'links' => function ($model) {
                return $model->getLinks();
            },
        ];
    }

    public function getLinks()
    {
        return [
            Link::REL_SELF => Url::to(['client/view', 'id' => $this->id], true)
        ];
    }
}