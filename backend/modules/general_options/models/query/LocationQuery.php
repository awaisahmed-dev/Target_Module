<?php

namespace backend\modules\general_options\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\general_options\models\Location]].
 *
 * @see \backend\modules\general_options\models\Location
 */
class LocationQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere('[[status]]=1');
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\Location[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\Location|array|null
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
               $this->andWhere(['location.organization_id' => \Yii::$app->user->identity->organization_id]);
            return parent::prepare($builder);
    }

    public function getProviderContractsLocations(){ //update this method to load contract client locations for provider login
        return $this->andWhere(['organization_id' => \Yii::$app->user->identity->organization_id]);
    }
}
