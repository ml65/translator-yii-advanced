<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "translator".
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property bool $works_weekdays
 * @property bool $works_weekends
 * @property Language[] $languages
 */
class Translator extends \yii\db\ActiveRecord
{
    /**
     * @var array Виртуальное свойство для работы с языками в форме
     */
    public $languageIds = [];


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%translator}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'email'], 'required'],
            [['name', 'email'], 'string', 'max' => 255],
            [['works_weekdays', 'works_weekends'], 'boolean'],
            [['languageIds'], 'required', 'message' => 'Необходимо выбрать хотя бы один язык'],
            [['languageIds'], 'each', 'rule' => ['integer']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        // Устанавливаем значения по умолчанию для новых записей
        if ($this->isNewRecord) {
            $this->works_weekdays = true;
            $this->works_weekends = false;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function loadDefaultValues($skipIfSet = true)
    {
        parent::loadDefaultValues($skipIfSet);
        // Устанавливаем значения по умолчанию, если они не установлены
        if (!$skipIfSet || $this->works_weekdays === null) {
            $this->works_weekdays = true;
        }
        if (!$skipIfSet || $this->works_weekends === null) {
            $this->works_weekends = false;
        }
        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'email' => 'Email',
            'languageIds' => 'Языки',
            'works_weekdays' => 'Работает в рабочие дни',
            'works_weekends' => 'Работает в выходные',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function afterFind()
    {
        parent::afterFind();
        // Загружаем связанные языки в виртуальное свойство
        $this->languageIds = $this->getLanguages()->select('id')->column();
    }

    /**
     * {@inheritdoc}
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        // Сохраняем связи с языками
        // Удаляем старые связи (для существующих записей)
        \Yii::$app->db->createCommand()
            ->delete('{{%translator_language}}', ['translator_id' => $this->id])
            ->execute();
        
        // Добавляем новые связи
        if (!empty($this->languageIds)) {
            $rows = [];
            foreach ($this->languageIds as $languageId) {
                $rows[] = [$this->id, $languageId];
            }
            \Yii::$app->db->createCommand()
                ->batchInsert('{{%translator_language}}', ['translator_id', 'language_id'], $rows)
                ->execute();
        }
    }

    /**
     * Gets query for [[Languages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLanguages()
    {
        return $this->hasMany(Language::class, ['id' => 'language_id'])
            ->viaTable('{{%translator_language}}', ['translator_id' => 'id']);
    }
}

