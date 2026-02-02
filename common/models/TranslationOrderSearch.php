<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\TranslationOrder;

/**
 * TranslationOrderSearch represents the model behind the search form of `common\models\TranslationOrder`.
 */
class TranslationOrderSearch extends TranslationOrder
{
    /**
     * @var string Имя пользователя для фильтрации
     */
    public $userName;

    /**
     * @var string Имя переводчика для фильтрации
     */
    public $translatorName;

    /**
     * @var string Название языка для фильтрации
     */
    public $languageName;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'translator_id', 'language_id'], 'integer'],
            [['title', 'rental_date', 'userName', 'translatorName', 'languageName'], 'safe'],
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
        $query = TranslationOrder::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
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
            'user_id' => $this->user_id,
            'translator_id' => $this->translator_id,
            'language_id' => $this->language_id,
            'rental_date' => $this->rental_date,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title]);

        // Фильтрация по пользователю через join
        if ($this->userName) {
            $query->joinWith('user')
                ->andFilterWhere(['like', '{{%user}}.username', $this->userName]);
        }

        // Фильтрация по переводчику через join
        if ($this->translatorName) {
            $query->joinWith('translator')
                ->andFilterWhere(['like', '{{%translator}}.name', $this->translatorName]);
        }

        // Фильтрация по языку через join
        if ($this->languageName) {
            $query->joinWith('language')
                ->andFilterWhere(['like', '{{%language}}.name', $this->languageName]);
        }

        // Группируем, чтобы избежать дубликатов при использовании joinWith
        if ($this->userName || $this->translatorName || $this->languageName) {
            $query->groupBy('{{%translation_order}}.id');
        }

        return $dataProvider;
    }
}

