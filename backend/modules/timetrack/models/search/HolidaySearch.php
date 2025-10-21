<?php

namespace backend\modules\timetrack\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Holiday;

class HolidaySearch extends Holiday
{
    public function rules()
    {
        return [
            [['id', 'organization_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['name', 'date'], 'safe'],
            [['repeat_yearly'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Holiday::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'date' => SORT_DESC,
                ]
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if (isset(Yii::$app->user->organization->id)) {
            $query->andFilterWhere(['organization_id' => Yii::$app->user->organization->id]);
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'date' => $this->date,
            'repeat_yearly' => $this->repeat_yearly,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }
}