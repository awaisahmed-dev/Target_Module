<?php

namespace api\modules\v1\resources;

use yii\helpers\Url;
use yii\web\Link;
use yii\web\Linkable;

class Provider extends \common\models\Provider implements Linkable
{
    public function fields()
    {
        return [
            'id',
            'title',
            'per_occurence_initial_fee',
            // Add other relevant fields
        ];
    }

    public function getLinks()
    {
        return [
            Link::REL_SELF => Url::to(['provider/view', 'id' => $this->id], true)
        ];
    }
}
