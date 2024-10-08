<?php

namespace backend\modules\issuetracker\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\issuetracker\models\IssueTracker;
use common\components\DateRangeFilterTrait;
use common\models\User; 

/**
 * IssueTrackerSearch represents the model behind the search form about `backend\modules\issuetracker\models\IssueTracker`.
 */
class IssueTrackerSearch extends IssueTracker
{
    /**
     * @inheritdoc
     */

    use DateRangeFilterTrait;

    public $created_at;
    public $created_by;
    public function rules()
    {
        return [
            [['id', 'logged_by','created_by'], 'integer'],
            [[ 'assigned_to', 'subject', 'details', 'type', 'status', 'priority', 'related_to', 'date_created', 'date_requested_by', 'resolution', 'testing_steps','created_at'], 'safe'],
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

     public function getUserList()
{
    return User::find()->select(['username', 'id'])->indexBy('id')->column();
}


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
            'status' => $this->status,
            'date_created' => $this->date_created,
            
            'updated_at' =>$this->updated_at,
            'updated_by' =>$this->updated_by,
            'date_requested_by' => $this->date_requested_by,
            // 'assigned_to' => $this->assigned_to,
        ]);
        $this->applyDateRangeFilter($query, 'created_at', $this->created_at);

       $query->andFilterWhere(['like', 'subject', $this->subject])
            ->andFilterWhere(['like', 'assigned_to', $this->assigned_to])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['like', 'type', $this->type])
            // ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'priority', $this->priority])
            ->andFilterWhere(['like', 'related_to', $this->related_to])
            ->andFilterWhere(['like', 'resolution', $this->resolution])
            ->andFilterWhere(['like', 'testing_steps', $this->testing_steps])
            ->andFilterWhere(['created_by' => $this->created_by]);


        return $dataProvider;
    }
}
