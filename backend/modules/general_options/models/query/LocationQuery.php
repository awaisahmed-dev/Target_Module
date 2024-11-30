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

    public function getProviderContractsLocations(){ //update this method to load contract client locations for provider login
        return $this->andWhere(['organization_id' => \Yii::$app->user->identity->organization_id]);
    }
}
