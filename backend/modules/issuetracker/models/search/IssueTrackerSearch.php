<?php

namespace backend\modules\issuetracker\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\issuetracker\models\IssueTracker;

/**
 * IssueTrackerSearch represents the model behind the search form about `backend\modules\issuetracker\models\IssueTracker`.
 */
class IssueTrackerSearch extends IssueTracker
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'logged_by', 'assigned_to'], 'integer'],
            [['subject', 'details', 'type', 'status', 'priority', 'related_to', 'date_created', 'date_requested_by', 'resolution', 'testing_steps','created_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = IssueTracker::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'logged_by' => $this->logged_by,
            'date_created' => $this->date_created,
            'created_at' =>$this->created_at,
            'created_by' =>$this->created_by,
            'updated_at' =>$this->updated_at,
            'updated_by' =>$this->updated_by,
            'date_requested_by' => $this->date_requested_by,
            'assigned_to' => $this->assigned_to,
        ]);

        // if ($this->created_at !== null) {
        //     $query->andFilterWhere(['between', 'created_at', $this->created_at, $this->created_at + 3600 * 24]);
        // }

        $query->andFilterWhere(['like', 'subject', $this->subject])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'priority', $this->priority])
            ->andFilterWhere(['like', 'related_to', $this->related_to])
            ->andFilterWhere(['like', 'resolution', $this->resolution])
            ->andFilterWhere(['like', 'testing_steps', $this->testing_steps]);

        return $dataProvider;
    }
}
