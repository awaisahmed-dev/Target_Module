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
}
