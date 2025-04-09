<?php

namespace backend\modules\timetrack\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\timetrack\models\Invoice]].
 *
 * @see \backend\modules\timetrack\models\Invoice
 */
class InvoiceQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Invoice[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Invoice|array|null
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

               if (\Yii::$app->user->role == 'provider' && $this->modelClass::getTableSchema()->getColumn('provider_id'))
               $this->andWhere(['provider_id' => \Yii::$app->user->provider->id]);   
            return parent::prepare($builder);
    }
}
