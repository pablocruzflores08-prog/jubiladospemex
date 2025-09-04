<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Prestamos;

/**
 * PrestamosSearch represents the model behind the search form of `app\models\Prestamos`.
 */
class PrestamosSearch extends Prestamos
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'ficha', 'plazo_a_pagar', 'catorcenas'], 'integer'],
            [['nombre', 'apaterno', 'amaterno', 'fecha', 'telefono', 'banco'], 'safe'],
            [['cantidad_solicitada', 'descuento_por_catorcenas', 'adeudo_anterior', 'prestamo', 'recuperacion', 'saldo'], 'number'],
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
        $query = Prestamos::find();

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
            'fecha' => $this->fecha,
            'cantidad_solicitada' => $this->cantidad_solicitada,
            'plazo_a_pagar' => $this->plazo_a_pagar,
            'catorcenas' => $this->catorcenas,
            'descuento_por_catorcenas' => $this->descuento_por_catorcenas,
            'adeudo_anterior' => $this->adeudo_anterior,
            'prestamo' => $this->prestamo,
            'recuperacion' => $this->recuperacion,
            'saldo' => $this->saldo,
        ]);

        $query->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'apaterno', $this->apaterno])
            ->andFilterWhere(['like', 'amaterno', $this->amaterno])
            ->andFilterWhere(['like', 'telefono', $this->telefono])
            ->andFilterWhere(['like', 'banco', $this->banco]);

        return $dataProvider;
    }
}
