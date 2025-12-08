<?php

namespace backend\modules\expense\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\expense\models\Expense;
use common\models\User; 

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
            [['id', 'status', 'created_by', 'updated_by', 'is_approved', 'approved_by', 'contract_id', 'client_id'], 'integer'],
            [[ 'created_at', 'updated_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['expense_report_by_user', 'subject', 'details_description', 'type', 'billable_to', 'client', 'date', 'upload_receipt'], 'safe'],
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
        $query = Expense::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

         if(Yii::$app->request->get('_month') != null){
            $query->andWhere(new \yii\db\Expression('DATE_FORMAT(date, "%m") = :month'), [
            ':month' => str_pad(Yii::$app->request->get('_month'), 2, '0', STR_PAD_LEFT),
        ]);
        }
        if(Yii::$app->request->get('_year') != null){
            $query->andWhere(new \yii\db\Expression('DATE_FORMAT(date, "%Y") = :year'), [
            ':year' => str_pad(Yii::$app->request->get('_year'), 2, '0', STR_PAD_LEFT),
        ]);
        }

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
            'status' => $this->status,
            'is_approved' => $this->is_approved,
            'approved_by' => $this->approved_by,
            'date' => $this->date,
            'total_amount' => $this->total_amount,
            'billable_to' => $this->billable_to,
            'contract_id' => $this->contract_id,
            'contract_id' => $this->contract_id,
            'client_id' => $this->client_id,

            
        ]);

        $query->andFilterWhere(['like', 'expense_report_by_user', $this->expense_report_by_user])
            ->andFilterWhere(['like', 'subject', $this->subject])
            ->andFilterWhere(['like', 'details_description', $this->details_description])
            ->andFilterWhere(['like', 'type', $this->type])
            
            ->andFilterWhere(['like', 'upload_receipt', $this->upload_receipt])
            ->andFilterWhere(['created_by' => $this->created_by])
            ->andFilterWhere(['updated_by' => $this->updated_by]);

        return $dataProvider;
    }
}
