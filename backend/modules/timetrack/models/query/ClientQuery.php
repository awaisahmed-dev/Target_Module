<?php

namespace backend\modules\timetrack\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\timetrack\models\Client]].
 *
 * @see \backend\modules\timetrack\models\Client
 */
class ClientQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere('[[status]]=1')->orderBy(['title' => SORT_ASC]);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Client[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Client|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
