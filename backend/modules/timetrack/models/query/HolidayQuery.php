<?php

namespace backend\modules\timetrack\models\query;

use yii\db\ActiveQuery;

class HolidayQuery extends ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['status' => 1]);
    }

    public function byOrganization($organizationId)
    {
        return $this->andWhere(['organization_id' => $organizationId]);
    }

    public function byDate($date)
    {
        return $this->andWhere(['date' => $date]);
    }

    public function byYear($year)
    {
        return $this->andWhere(['YEAR(date)' => $year]);
    }

    public function recurring()
    {
        return $this->andWhere(['repeat_yearly' => 1]);
    }

    public function isHoliday($date, $organizationId = null, $entityType = null, $entityId = null)
    {
        $holiday = $this->byDate($date)->byOrganization($organizationId)->active()->one();
        
        if (!$holiday) {
            $month = date('m', strtotime($date));
            $day = date('d', strtotime($date));
            
            $holiday = (new static(get_called_class()))
                ->byOrganization($organizationId)
                ->andWhere(['MONTH(date)' => $month])
                ->andWhere(['DAY(date)' => $day])
                ->andWhere(['repeat_yearly' => 1])
                ->active()
                ->one();
        }

        if ($holiday && $entityType && $entityId) {
            $exceptions = $holiday->getHolidayExceptions()
                ->andWhere(['entity_type' => $entityType])
                ->andWhere(["{$entityType}_id" => $entityId])
                ->exists();
            
            return $exceptions ? false : $holiday;
        }

        return $holiday;
    }
}