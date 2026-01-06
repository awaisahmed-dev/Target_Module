<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\TimeEntry;
use common\models\User; 

/**
 * TimeEntrySearch represents the model behind the search form about `backend\modules\timetrack\models\TimeEntry`.
 */
class TimeEntrySearch extends TimeEntry
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'provider_id', 'client_id', 'location_id', 'contract_id', 'count', 'type', 'is_locked', 'status', 'created_by', 'updated_by'], 'integer'],
            [[ 'created_at', 'updated_at'] ,'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['title', 'details', 'start_time', 'end_time'], 'safe'],
            [['provider_fee', 'client_charge'], 'number'],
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
    public function getUserList()
    {
        return User::find()->select(['username', 'id'])->indexBy('id')->column();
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
        $query = TimeEntry::find();
        
       
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => Yii::$app->request->cookies->getValue('_grid_page_size', 20),
			],
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],],
        ]);
        
        $query->andFilterWhere(['month(start_time)'=>Yii::$app->request->get('_month')]);
        $query->andFilterWhere(['year(start_time)'=>Yii::$app->request->get('_year')]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        if ($this->created_at !== null) {
            $query->andFilterWhere(['between', 'created_at', $this->created_at, $this->created_at + 3600 * 24]);
        }

        if ($this->updated_at !== null) {
            $query->andFilterWhere(['between', 'updated_at', $this->updated_at, $this->updated_at + 3600 * 24]);
        }
        
        //  $query->month('start_time', '12');

        $query->andFilterWhere([
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'provider_id' => $this->provider_id,
            'client_id' => $this->client_id,
            'location_id' => $this->location_id,
            'contract_id' => $this->contract_id,
            'provider_fee' => $this->provider_fee,
            'client_charge' => $this->client_charge,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'count' => $this->count,
            'type' => $this->type,
            // 'is_locked' => $this->is_locked,
            'status' => $this->status,
           
        ]);
       
        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['created_by' => $this->created_by])
            ->andFilterWhere(['updated_by' => $this->updated_by]);
        if($this->is_locked ==1)
        $query->andFilterWhere(['>','is_locked' , $this->is_locked]);
        else
        $query->andFilterWhere(['is_locked' => $this->is_locked]);
        return $dataProvider;
    }
}
