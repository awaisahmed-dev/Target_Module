<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\DeveloperProgress;

/**
 * DeveloperProgressSearch represents the model behind the search form about `backend\modules\timetrack\models\DeveloperProgress`.
 */
class DeveloperProgressSearch extends DeveloperProgress
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'developer_id', 'issue_id', 'status', 'privacy_level', 'created_at'], 'integer'],
            [['date', 'type', 'import_key'], 'safe'],
            [['above_beyond_coding', 'superb_documentation', 'fail_to_communicate_understanding', 'fail_to_test_work', 'poor_error_handling', 'fail_to_update_status', 'delayed_rebase', 'excessive_time_spent', 'missing_work_log', 'grammatical_errors', 'total_score'], 'number'],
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
        $query = DeveloperProgress::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'developer_id' => $this->developer_id,
            'issue_id' => $this->issue_id,
            'date' => $this->date,
            'above_beyond_coding' => $this->above_beyond_coding,
            'superb_documentation' => $this->superb_documentation,
            'fail_to_communicate_understanding' => $this->fail_to_communicate_understanding,
            'fail_to_test_work' => $this->fail_to_test_work,
            'poor_error_handling' => $this->poor_error_handling,
            'fail_to_update_status' => $this->fail_to_update_status,
            'delayed_rebase' => $this->delayed_rebase,
            'excessive_time_spent' => $this->excessive_time_spent,
            'missing_work_log' => $this->missing_work_log,
            'grammatical_errors' => $this->grammatical_errors,
            'total_score' => $this->total_score,
            'status' => $this->status,
            'privacy_level' => $this->privacy_level,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'import_key', $this->import_key]);

        return $dataProvider;
    }
}
