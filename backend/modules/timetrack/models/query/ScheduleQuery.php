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
    
    public function getSchedulesList()
    {
        return Yii::$app->user->role == 'provider'?  $this->getProviderSchedules()->active() : $this->all();
    }
}
