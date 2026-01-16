<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\DuePayments;
use common\models\User; 

/**
 * DuePaymentsSearch represents the model behind the search form about `backend\modules\timetrack\models\DuePayments`.
 */
class DuePaymentsSearch extends DuePayments
{
    public $provider_title;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'provider_id', 'payment_status', 'status', 'created_by', 'updated_by', 'contract_id'], 'integer'],
            [[ 'created_at', 'updated_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['title', 'details', 'date', 'provider_title'], 'safe'],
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
        $query = DuePayments::find();

        $query->joinWith(['provider']); 

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

         $dataProvider->sort->attributes['provider_title'] = [
            'asc' => ['provider.title' => SORT_ASC],  // 'provider' is the actual table name
            'desc' => ['provider.title' => SORT_DESC],
        ];

         if(Yii::$app->request->get('_month') != null){
            $query->andWhere(new \yii\db\Expression('DATE_FORMAT(date, "%m") = :month'), [
            ':month' => str_pad(Yii::$app->request->get('_month'), 2, '0', STR_PAD_LEFT)-1,
        ]);
        }
        if(Yii::$app->request->get('_year') != null){
            if(Yii::$app->request->get('_month') >1)
                $query->andWhere(new \yii\db\Expression('DATE_FORMAT(date, "%Y") = :year'), [
            ':year' => str_pad(Yii::$app->request->get('_year'), 2, '0', STR_PAD_LEFT), ]);
            else
                $query->andWhere(new \yii\db\Expression('DATE_FORMAT(date, "%Y") = :year'), [
            ':year' => str_pad(Yii::$app->request->get('_year'), 2, '0', STR_PAD_LEFT)-1,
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
            'due_payments.id' => $this->id,
            'due_payments.organization_id' => $this->organization_id,
            'provider_id' => $this->provider_title,
            'date' => $this->date,
            'total_amount' => $this->total_amount,
            'payment_status' => $this->payment_status,
            'status' => $this->status,
            
            'contract_id' => $this->contract_id,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            // ->andFilterWhere(['like', 'provider.title', $this->provider_title]) // commented as provider searchnot working
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['created_by' => $this->created_by])
            ->andFilterWhere(['updated_by' => $this->updated_by]);

        return $dataProvider;
    }
}
