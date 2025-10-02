<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\ClientEvaluation;

/**
 * ClientEvaluationSearch represents the model behind the search form about `backend\modules\timetrack\models\ClientEvaluation`.
 */
class ClientEvaluationSearch extends ClientEvaluation
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'client_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['new_eval_time', 'follow_up_time', 'hours_standard', 'max_evals', 'max_folllow_up', 'type', 'details'], 'safe'],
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
        $query = ClientEvaluation::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'client_id' => $this->client_id,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'new_eval_time', $this->new_eval_time])
            ->andFilterWhere(['like', 'follow_up_time', $this->follow_up_time])
            ->andFilterWhere(['like', 'hours_standard', $this->hours_standard])
            ->andFilterWhere(['like', 'max_evals', $this->max_evals])
            ->andFilterWhere(['like', 'max_folllow_up', $this->max_folllow_up])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'details', $this->details]);

        return $dataProvider;
    }
}
