<?php

namespace backend\modules\timetrack\models\query;

/**
 * This is the ActiveQuery class for [[\backend\modules\timetrack\models\Holiday]].
 *
 * @see \backend\modules\timetrack\models\Holiday
 */
class HolidayQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere('[[status]]=1')->orderBy(['title' => SORT_ASC]);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Holiday[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\Holiday|array|null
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
