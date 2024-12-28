<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\ServiceFeedback;
use common\models\User; 

/**
 * ServiceFeedbackSearch represents the model behind the search form about `backend\modules\timetrack\models\ServiceFeedback`.
 */
class ServiceFeedbackSearch extends ServiceFeedback
{
    public $time_entry_month;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'provider_id', 'time_entry_id', 'scheduled_patients', 'new_patients', 'follow_up', 'no_show', 'canceled_patients', 'unutilized_time', 'is_private', 'status', 'created_by', 'updated_by'], 'integer'],
            [[ 'created_at', 'updated_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['time_entry_date', 'details','time_entry_month', 'status'], 'safe'],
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
        $query = ServiceFeedback::find();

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
        if (!empty($this->time_entry_date)) {
            $query->andWhere(new \yii\db\Expression('MONTH(time_entry_date) = :month', [
                ':month' => $this->time_entry_date
            ]));
        }
        
        $query->andFilterWhere([
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'provider_id' => $this->provider_id,
            'time_entry_id' => $this->time_entry_id,
            // 'time_entry_date' => $this->time_entry_date,
            'scheduled_patients' => $this->scheduled_patients,
            'new_patients' => $this->new_patients,
            'follow_up' => $this->follow_up,
            'no_show' => $this->no_show,
            'canceled_patients' => $this->canceled_patients,
            'unutilized_time' => $this->unutilized_time,
            'is_private' => $this->is_private,
            'status' => $this->status,
           
        ]);

        $query->andFilterWhere(['like', 'details', $this->details])
        ->andFilterWhere(['created_by' => $this->created_by])
            ->andFilterWhere(['updated_by' => $this->updated_by]);

        return $dataProvider;
    }
}
