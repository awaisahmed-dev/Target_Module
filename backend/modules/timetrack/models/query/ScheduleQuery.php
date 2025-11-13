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
        return $this->andWhere('[[schedule.status]]=1');
    }
    public function calendarList($start, $end)
    {   if(!$start) return $this->active();
        return $this
        ->joinWith('contract')
        ->andWhere(['contract.status' => 1])
        ->andWhere("schedule.schedule_type is null")
        ->andWhere(['or',
           [ 'and', ['follow_contract_dates'=> 1], ['<=', 'contract.start_date', $end],['>', 'contract.end_date', $start]],
           [ 'and', ['follow_contract_dates'=> 1], ['<=', 'contract.start_date', $start],[ 'contract.end_date'=>null]],
           ['and',  ["<=", 'schedule.start_date', $end], [">=", 'schedule.end_date',  $start]]
             
        ])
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
    /**
	*	Added to filter organization data
	*/
	
	public function prepare($builder)
    {
            //$this->andWhere(['status' => '1']);
            if(isset(\Yii::$app->user->isSuperadmin) and \Yii::$app->user->isSuperadmin)
                return parent::prepare($builder);
			else 
               $this->andWhere(['schedule.organization_id' => \Yii::$app->user->identity->organization_id]);
            return parent::prepare($builder);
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
