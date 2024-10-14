<?php

namespace api\modules\v1\resources;

use yii\helpers\Url;
use yii\web\Link;
use yii\web\Linkable;

class Client extends \common\models\Client implements Linkable
{
    public function fields()
    {
        return [
            'id',
            'name',
            'per_hour_charge',
            'monthly_charge',
            'fix_charge',
            'per_pt',
            

            // Add other relevant fields
        ];
    }

    public function getLinks()
    {
        return [
            Link::REL_SELF => Url::to(['client/view', 'id' => $this->id], true)
        ];
    }
}
