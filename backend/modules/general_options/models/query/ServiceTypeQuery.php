<?php

namespace backend\modules\general_options\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\general_options\models\ServiceType]].
 *
 * @see \backend\modules\general_options\models\ServiceType
 */
class ServiceTypeQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\ServiceType[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\ServiceType|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
