<?php

namespace common\components;

trait DateRangeFilterTrait
{
    /**
     * Apply date range filter to a query
     *
     * @param \yii\db\ActiveQuery $query
     * @param string $attribute the attribute to filter (e.g. 'created_at')
     * @param string $value the value containing the date range (e.g. '2024-01-01 - 2024-01-10')
     */
    public function applyDateRangeFilter($query, $attribute, $value)
    {
        if ($value !== null) {
            $dateRange = explode(' - ', $value);
            $startDate = strtotime($dateRange[0]);
            $endDate = isset($dateRange[1]) ? strtotime($dateRange[1]) : strtotime($dateRange[0] . ' +1 day');
            $query->andFilterWhere(['between', $attribute, $startDate, $endDate]);
        }
    }
}
