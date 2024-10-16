<?php

namespace backend\modules\timetrack\models\query;
use Yii;
/**
 * This is the ActiveQuery class for [[\backend\modules\timetrack\models\Schedule]].
 *
 * @see \backend\modules\timetrack\models\Schedule
 */
class ScheduleQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere('[[status]]=1');
    }
    public function calendarList($start, $end)
    {   if(!$start) return $this->active();
        return $this
        ->joinWith('contract')
        ->where(["<=", 'schedule.start_date', $start])
        ->where(["<=", 'schedule.start_date', $end])
        ->andWhere([">=", 'schedule.end_date',  $start])
        ->orWhere(['and',
            ['follow_contract_dates'=> 1],
            ['<', 'contract.start_date', $start],
            ['>', 'contract.end_date', $end],
             
        ])
        ->orWhere(['and',
            ['follow_contract_dates'=> 1],
            ['<', 'contract.start_date', $start],
            [ 'contract.end_date'=>null],
             
        ])
        // ->createCommand()->getRawSQl();
        ;
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Schedule[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Schedule|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function getProviderSchedules()
    {
        return $this->andWhere(['provider_id'=> Yii::$app->user->provider->id]);
    }
    
    public function getSchedulesList($start=null, $end=null)
    {
        return Yii::$app->user->role == 'provider'?  $this->getProviderSchedules()->active() : $this->calendarList($start, $end);
    }
}
