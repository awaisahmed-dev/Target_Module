<?php

namespace backend\modules\general_options\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\general_options\models\Category]].
 *
 * @see \backend\modules\general_options\models\Category
 */
class CategoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\Category[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\Category|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
