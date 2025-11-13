<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Contract;
use common\models\User; 

/**
 * ContractSearch represents the model behind the search form about `backend\modules\timetrack\models\Contract`.
 */
class ContractSearch extends Contract
{
    public $start_date;
public $end_date;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'service_id', 'client_id', 'provider_id', 'type', 'type_client_contract', 'currency', 'status', 'created_by', 'updated_by'], 'integer'],
            [[ 'created_at', 'updated_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['title', 'details', 'additional_fee_label','start_date', 'end_date'], 'safe'],
            
            [['provider_fee', 'additional_fee', 'client_charges'], 'number'],
           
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
        $query = Contract::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        Yii::error("Search params - Start Date: {$this->start_date}, End Date: {$this->end_date}");

        if (!empty($this->start_date)) {
            $formatted_start_date = date('Y-m-d', strtotime(str_replace('.', '/', $this->start_date)));
            $query->andWhere("DATE(start_date) = :start_date", [':start_date' => $formatted_start_date]);
        }

        if (!empty($this->end_date)) {
            $formatted_end_date = date('Y-m-d', strtotime(str_replace('.', '/', $this->end_date)));
            $query->andWhere("DATE(end_date) = :end_date", [':end_date' => $formatted_end_date]);
        }
       
        if ($this->created_at !== null) {
            $query->andFilterWhere(['between', 'created_at', $this->created_at, $this->created_at + 3600 * 24]);
        }

        if ($this->updated_at !== null) {
            $query->andFilterWhere(['between', 'updated_at', $this->updated_at, $this->updated_at + 3600 * 24]);
        }

        // if ($this->start_date) {
        //     $query->andFilterWhere(['>=', 'start_date', strtotime($this->start_date)]);
        // }
        // if ($this->end_date) {
        //     $query->andFilterWhere(['>=', 'end_date', strtotime($this->end_date)]);
        // }


        $query->andFilterWhere([
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'service_id' => $this->service_id,
            'client_id' => $this->client_id,
            'provider_id' => $this->provider_id,
            'type' => $this->type,
            'type_client_contract' => $this->type_client_contract,
            'provider_fee' => $this->provider_fee,
            'additional_fee' => $this->additional_fee,
            'client_charges' => $this->client_charges,
            'currency' => $this->currency,
            
            'status' => $this->status,
            
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['like', 'additional_fee_label', $this->additional_fee_label])
            ->andFilterWhere(['created_by' => $this->created_by])
            ->andFilterWhere(['updated_by' => $this->updated_by]);
            

        return $dataProvider;
    }
}
