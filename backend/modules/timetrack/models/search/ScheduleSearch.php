<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Schedule;
use common\models\User; 

/**
 * ScheduleSearch represents the model behind the search form about `backend\modules\timetrack\models\Schedule`.
 */
class ScheduleSearch extends Schedule
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'provider_id', 'client_id', 'location_id',  'contract_id', 'day_of_week', 'status', 'created_by', 'updated_by'], 'integer'],
            [[ 'created_at', 'updated_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['title', 'date', 'start_time', 'end_time', 'expiry_date', 'details'], 'safe'],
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
        $query = Schedule::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        if ($this->created_at !== null) {
            $query->andFilterWhere(['between', 'created_at', $this->created_at, $this->created_at + 3600 * 24]);
        }

        if ($this->updated_at !== null) {
            $query->andFilterWhere(['between', 'updated_at', $this->updated_at, $this->updated_at + 3600 * 24]);
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'schedule.provider_id' => $this->provider_id,
            'schedule.client_id' => $this->client_id,
            'schedule.location_id' => $this->location_id,
            'schedule.contract_id' => $this->contract_id,
            'day_of_week' => $this->day_of_week,
            'date' => $this->date,
            'expiry_date' => $this->expiry_date,
            'schedule.status' => $this->status,
            
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'start_time', $this->start_time])
            ->andFilterWhere(['like', 'end_time', $this->end_time])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['created_by' => $this->created_by])
            ->andFilterWhere(['updated_by' => $this->updated_by]);

        return $dataProvider;
    }
}
