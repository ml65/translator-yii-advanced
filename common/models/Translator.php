<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "translator".
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $language
 */
class Translator extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'translator';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'email', 'language'], 'required'],
            [['name', 'email', 'language'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'language' => 'Language',
        ];
    }

}

