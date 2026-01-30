<?php

namespace backend\modules\general_options\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\general_options\models\RateCard]].
 *
 * @see \backend\modules\general_options\models\RateCard
 */
class RateCardQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\RateCard[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\RateCard|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
