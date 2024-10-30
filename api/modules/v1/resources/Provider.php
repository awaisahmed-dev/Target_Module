<?php

namespace api\modules\v1\resources;

use yii\helpers\Url;
use yii\web\Link;
use yii\web\Linkable;

class Provider extends \backend\modules\timetrack\models\Provider implements Linkable
{
    public function fields()
    {
        return [
            'id',
            'title',
            'per_hour_fee',
            'per_occurence_initial_fee',
            'per_occurence_follow_up_fee',
            'np_supervision_fee',
            'student_supervision_wk',
            'per_day_fee',
            'in_person',
           'updated_at' ,

            
        ];
    }

    public function getLinks()
    {
        return [
            Link::REL_SELF => Url::to(['provider/view', 'id' => $this->id], true)
        ];
    }
}
