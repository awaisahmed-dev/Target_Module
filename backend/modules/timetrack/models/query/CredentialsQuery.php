<?php

namespace backend\modules\timetrack\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\timetrack\models\Credentials]].
 *
 * @see \backend\modules\timetrack\models\Credentials
 */
class CredentialsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Credentials[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Credentials|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
