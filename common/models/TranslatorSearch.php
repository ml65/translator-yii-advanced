<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Translator;
use common\models\TranslationOrder;

/**
 * TranslatorSearch represents the model behind the search form of `common\models\Translator`.
 */
class TranslatorSearch extends Translator
{
    /**
     * {@inheritdoc}
     */
    /**
     * @var int ID языка для поиска
     */
    public $languageId;

    public function rules()
    {
        return [
            [['id', 'languageId'], 'integer'],
            [['name', 'email'], 'safe'],
            [['works_weekdays', 'works_weekends'], 'boolean'],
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
        $query = Translator::find();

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
            'works_weekdays' => $this->works_weekdays,
            'works_weekends' => $this->works_weekends,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'email', $this->email]);

        // Фильтрация по языку через join с промежуточной таблицей
        if ($this->languageId) {
            $query->joinWith('languages')
                ->andWhere(['{{%language}}.id' => $this->languageId])
                ->groupBy('{{%translator}}.id'); // Группируем, чтобы избежать дубликатов
        }

        return $dataProvider;
    }

    /**
     * Находит доступных переводчиков для указанной даты и языка
     * 
     * @param string $date Дата в формате Y-m-d
     * @param int $language_id ID языка
     * @return \yii\db\ActiveQuery Запрос для получения доступных переводчиков
     */
    public function findAvailableTranslators($date, $language_id)
    {
        // Валидация входных параметров
        if (empty($date) || empty($language_id)) {
            return Translator::find()->where('1=0'); // Возвращаем пустой запрос
        }

        // Получаем занятых переводчиков на эту дату
        $busyTranslatorIds = TranslationOrder::find()
            ->select('translator_id')
            ->where(['rental_date' => $date])
            ->column();

        // Строим запрос для доступных переводчиков
        $query = Translator::find()
            ->joinWith('languages')
            ->where(['{{%language}}.id' => $language_id]);

        // Исключаем занятых переводчиков
        if (!empty($busyTranslatorIds)) {
            $query->andWhere(['not in', '{{%translator}}.id', $busyTranslatorIds]);
        }

        // Определяем день недели и фильтруем по рабочим дням
        $dayOfWeek = date('N', strtotime($date)); // 1-7, где 1=понедельник, 7=воскресенье
        $isWeekend = ($dayOfWeek >= 6); // Суббота или воскресенье

        if ($isWeekend) {
            $query->andWhere(['{{%translator}}.works_weekends' => 1]);
        } else {
            $query->andWhere(['{{%translator}}.works_weekdays' => 1]);
        }

        // Группируем, чтобы избежать дубликатов при join
        $query->groupBy('{{%translator}}.id');

        return $query;
    }

    /**
     * Получает список доступных переводчиков в виде массива
     * 
     * @param string $date Дата в формате Y-m-d
     * @param int $language_id ID языка
     * @return array Массив с данными переводчиков [['id' => ..., 'name' => ..., 'email' => ...], ...]
     */
    public function getAvailableTranslatorsList($date, $language_id)
    {
        $translators = $this->findAvailableTranslators($date, $language_id)->all();
        
        $result = [];
        foreach ($translators as $translator) {
            $result[] = [
                'id' => $translator->id,
                'name' => $translator->name,
                'email' => $translator->email,
            ];
        }
        
        return $result;
    }
}

