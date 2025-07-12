<?php

namespace backend\modules\issuetracker\models;

/**
 * This is the ActiveQuery class for [[IssueTracker]].
 *
 * @see IssueTracker
 */
class IssueTrackerQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return IssueTracker[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return IssueTracker|array|null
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
            if(isset(\Yii::$app->user->isSuperadmin) and \Yii::$app->user->isSuperadmin or \Yii::$app->user->identity->organization_id==15)
                return parent::prepare($builder);
			else 
               $this->andWhere(['organization_id' => \Yii::$app->user->identity->organization_id]);
            
            if(\Yii::$app->user->role == 'provider') // Load provider entries only for provider login
                $this->andWhere([ 'created_by'=> \Yii::$app->user->id]); // this is not working while testing
            return parent::prepare($builder);
    }
}
