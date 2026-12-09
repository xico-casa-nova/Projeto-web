<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Evento;

/**
 * EventoSearch represents the model behind the search form of `common\models\Evento`.
 */
class EventoSearch extends Evento
{
    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['id', 'cliente_id', 'local_id', 'tipo_evento_id', 'num_estimado_pessoas'], 'integer'],
            [['titulo', 'descricao', 'data_inicio', 'data_fim', 'estado', 'criado_em', 'atualizado_em'], 'safe'],
            [['taxa_fixa_organizacao', 'taxa_plataforma_percentual'], 'number'],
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
        $query = Evento::find();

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
            'cliente_id' => $this->cliente_id,
            'local_id' => $this->local_id,
            'tipo_evento_id' => $this->tipo_evento_id,
            'num_estimado_pessoas' => $this->num_estimado_pessoas,
            'data_inicio' => $this->data_inicio,
            'data_fim' => $this->data_fim,
            'taxa_fixa_organizacao' => $this->taxa_fixa_organizacao,
            'taxa_plataforma_percentual' => $this->taxa_plataforma_percentual,
            'criado_em' => $this->criado_em,
            'atualizado_em' => $this->atualizado_em,
        ]);

        $query->andFilterWhere(['like', 'titulo', $this->titulo])
            ->andFilterWhere(['like', 'descricao', $this->descricao])
            ->andFilterWhere(['like', 'estado', $this->estado]);

        return $dataProvider;
    }
}
