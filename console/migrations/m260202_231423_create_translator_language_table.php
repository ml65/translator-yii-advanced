<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%translator_language}}`.
 */
class m260202_231423_create_translator_language_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%translator_language}}', [
            'translator_id' => $this->integer()->notNull()->comment('ID переводчика'),
            'language_id' => $this->integer()->notNull()->comment('ID языка'),
        ]);

        // Создаем составной первичный ключ
        $this->addPrimaryKey('pk-translator_language', '{{%translator_language}}', ['translator_id', 'language_id']);

        // Создаем внешний ключ для связи с таблицей переводчиков
        $this->addForeignKey(
            'fk-translator_language-translator_id',
            '{{%translator_language}}',
            'translator_id',
            '{{%translator}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Создаем внешний ключ для связи с таблицей языков
        $this->addForeignKey(
            'fk-translator_language-language_id',
            '{{%translator_language}}',
            'language_id',
            '{{%language}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Удаляем внешние ключи перед удалением таблицы
        $this->dropForeignKey('fk-translator_language-translator_id', '{{%translator_language}}');
        $this->dropForeignKey('fk-translator_language-language_id', '{{%translator_language}}');
        
        // Удаляем таблицу
        $this->dropTable('{{%translator_language}}');
    }
}
