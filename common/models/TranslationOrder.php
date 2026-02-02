<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "translation_order".
 *
 * @property int $id
 * @property int $user_id
 * @property int $translator_id
 * @property int $language_id
 * @property string $title
 * @property string $rental_date
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 * @property Translator $translator
 * @property Language $language
 */
class TranslationOrder extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%translation_order}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'translator_id', 'title', 'language_id', 'rental_date'], 'required'],
            [['user_id', 'translator_id', 'language_id'], 'integer'],
            [['rental_date'], 'date', 'format' => 'php:Y-m-d'],
            [['title'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['translator_id'], 'exist', 'skipOnError' => true, 'targetClass' => Translator::class, 'targetAttribute' => ['translator_id' => 'id']],
            [['language_id'], 'exist', 'skipOnError' => true, 'targetClass' => Language::class, 'targetAttribute' => ['language_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'translator_id' => 'Переводчик',
            'language_id' => 'Язык перевода',
            'title' => 'Тема перевода',
            'rental_date' => 'Дата перевода',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Gets query for [[Translator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslator()
    {
        return $this->hasOne(Translator::class, ['id' => 'translator_id']);
    }

    /**
     * Gets query for [[Language]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLanguage()
    {
        return $this->hasOne(Language::class, ['id' => 'language_id']);
    }
}

