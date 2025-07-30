<?php

namespace backend\modules\expense\models;

/**
 * This is the ActiveQuery class for [[Expense]].
 *
 * @see Expense
 */
class ExpenseQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Expense[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Expense|array|null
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

            if(\Yii::$app->user->role == 'provider')
            $this->andWhere(['expense_report_by_user' => \Yii::$app->user->id]);  
            return parent::prepare($builder);
    }
}
