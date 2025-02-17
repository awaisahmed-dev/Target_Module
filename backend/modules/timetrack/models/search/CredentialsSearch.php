<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Credentials;

/**
 * CredentialsSearch represents the model behind the search form about `backend\modules\timetrack\models\Credentials`.
 */
class CredentialsSearch extends Credentials
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'organization_id', 'status', 'provider_id'], 'integer'],
            [['state', 'medical_license', 'medical_license_expiration_date', 'medical_license_issuance_date', 'dea_number', 'dea_expiration_date', 'malpractice_insurance', 'malpractice_expiration_date', 'credentialing', 'pave_username', 'pave_password'], 'safe'],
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
        $query = Credentials::find();
        $query = Credentials::find()->joinWith('state');
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
        ]);
        $dataProvider->query->with('state');
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'provider_id' => $this->provider_id,
            'medical_license_expiration_date' => $this->medical_license_expiration_date,
            'medical_license_issuance_date' => $this->medical_license_issuance_date,
            'dea_expiration_date' => $this->dea_expiration_date,
            'malpractice_expiration_date' => $this->malpractice_expiration_date,
            'status' => $this->status,
            'state' => $this->state,
        ]);

        $query->andFilterWhere(['like', 'medical_license', $this->medical_license])
            ->andFilterWhere(['like', 'state', $this->state])
            ->andFilterWhere(['like', 'dea_number', $this->dea_number])
            ->andFilterWhere(['like', 'malpractice_insurance', $this->malpractice_insurance])
            ->andFilterWhere(['like', 'credentialing', $this->credentialing])
            ->andFilterWhere(['like', 'pave_username', $this->pave_username])
            ->andFilterWhere(['like', 'pave_password', $this->pave_password]);

        return $dataProvider;
    }
}
