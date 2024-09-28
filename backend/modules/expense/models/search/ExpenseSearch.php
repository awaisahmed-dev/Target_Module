<?php

namespace backend\modules\expense\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\expense\models\Expense;

/**
 * ExpenseSearch represents the model behind the search form about `backend\modules\expense\models\Expense`.
 */
class ExpenseSearch extends Expense
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['expense_report_by_user', 'subject', 'details_description', 'type', 'client', 'date', 'upload_receipt'], 'safe'],
            [['total_amount'], 'number'],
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
        $query = Expense::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
            'date' => $this->date,
            'total_amount' => $this->total_amount,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'expense_report_by_user', $this->expense_report_by_user])
            ->andFilterWhere(['like', 'subject', $this->subject])
            ->andFilterWhere(['like', 'details_description', $this->details_description])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'client', $this->client])
            ->andFilterWhere(['like', 'upload_receipt', $this->upload_receipt]);

        return $dataProvider;
    }
}
