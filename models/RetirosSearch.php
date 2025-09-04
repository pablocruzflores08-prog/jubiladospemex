<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Retiros;

/**
 * RetirosSearch represents the model behind the search form of `app\models\Retiros`.
 */
class RetirosSearch extends Retiros
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'ficha'], 'integer'],
            [['nombre', 'apaterno', 'amaterno'], 'safe'],
            [['saldo_anterior', 'solicita', 'saldo_actual'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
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
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Retiros::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'ficha' => $this->ficha,
            'saldo_anterior' => $this->saldo_anterior,
            'solicita' => $this->solicita,
            'saldo_actual' => $this->saldo_actual,
        ]);

        $query->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'apaterno', $this->apaterno])
            ->andFilterWhere(['like', 'amaterno', $this->amaterno]);

        return $dataProvider;
    }
}
