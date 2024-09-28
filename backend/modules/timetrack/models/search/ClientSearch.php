<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Client;

/**
 * ClientSearch represents the model behind the search form about `backend\modules\timetrack\models\Client`.
 */
class ClientSearch extends Client
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'status', 'updated_by',  'updated_at', 'user_id', 'ma_user_id', 'client_user_id'], 'integer'],
            [['title', 'details', 'phone', 'website', 'address', 'city', 'postal_code', 'state', 'county', 'type', 'dmh_level', 'clinic_license', 'dea_status', 'schedule_II_IV', 'emr', 'emr_staff_id', 'camera_ext', 'polycom_ip_address'], 'safe'],
            [['per_hour_charge', 'monthly_charge', 'fix_charge'], 'number'],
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
        $query = Client::find();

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
            'per_hour_charge' => $this->per_hour_charge,
            'monthly_charge' => $this->monthly_charge,
            'fix_charge' => $this->fix_charge,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user_id' => $this->user_id,
            'ma_user_id' => $this->ma_user_id,
            'client_user_id' => $this->client_user_id,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'website', $this->website])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'city', $this->city])
            ->andFilterWhere(['like', 'postal_code', $this->postal_code])
            ->andFilterWhere(['like', 'state', $this->state])
            ->andFilterWhere(['like', 'county', $this->county])
            ->andFilterWhere(['like', 'type', $this->type])
            ->andFilterWhere(['like', 'dmh_level', $this->dmh_level])
            ->andFilterWhere(['like', 'clinic_license', $this->clinic_license])
            ->andFilterWhere(['like', 'dea_status', $this->dea_status])
            ->andFilterWhere(['like', 'schedule_II_IV', $this->schedule_II_IV])
            ->andFilterWhere(['like', 'emr', $this->emr])
            ->andFilterWhere(['like', 'emr_staff_id', $this->emr_staff_id])
            ->andFilterWhere(['like', 'camera_ext', $this->camera_ext])
            ->andFilterWhere(['like', 'polycom_ip_address', $this->polycom_ip_address]);

        return $dataProvider;
    }
}
