<?php

namespace backend\modules\timetrack\models\query;
use Yii;
/**
 * This is the ActiveQuery class for [[\backend\modules\timetrack\models\Contract]].
 *
 * @see \backend\modules\timetrack\models\Contract
 */
class ContractQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere('[[status]]=1');
    }
    
    public function getProviderContracts()
    {
        return $this->andWhere(['provider_id'=> Yii::$app->user->provider->id]);
    }
    
    public function getContractsList()
    {
        return Yii::$app->user->role == 'provider'?  $this->getProviderContracts() : $this->active();
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Contract[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Contract|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
