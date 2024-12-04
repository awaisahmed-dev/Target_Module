<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 8/5/14
 * Time: 10:46 AM
 */

namespace common\models\query;

use yii\db\ActiveQuery;

class TimelineEventQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function today()
    {
        $this->andWhere(['>=', 'created_at', strtotime('today midnight')]);
        return $this;
    }

    public function prepare($builder)
    {
            //$this->andWhere(['status' => '1']);
            if(isset(\Yii::$app->user->isSuperadmin) and \Yii::$app->user->isSuperadmin)
                return parent::prepare($builder);
			else 
               $this->andWhere(['parent_id' => \Yii::$app->user->identity->organization_id]);
            return parent::prepare($builder);
    }
}
