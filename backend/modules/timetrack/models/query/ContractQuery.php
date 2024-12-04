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
    /**
	*	Added to filter organization data
	*/
	
	public function prepare($builder)
    {
            //$this->andWhere(['status' => '1']);
            if(isset(\Yii::$app->user->isSuperadmin) and \Yii::$app->user->isSuperadmin)
                return parent::prepare($builder);
			else 
               $this->andWhere(['organization_id' => \Yii::$app->user->identity->organization_id]);
            return parent::prepare($builder);
    }
}
