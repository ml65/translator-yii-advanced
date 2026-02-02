<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%translation_order}}`.
 */
class m260202_223905_create_translation_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%translation_order}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->comment('ID пользователя'),
            'translator_id' => $this->integer()->notNull()->comment('ID переводчика'),
            'rental_date' => $this->date()->notNull()->comment('Дата аренды (YYYY-MM-DD)'),
            'created_at' => $this->integer()->notNull()->comment('Дата создания'),
            'updated_at' => $this->integer()->notNull()->comment('Дата обновления'),
        ]);

        // Создаем внешний ключ для связи с таблицей пользователей (один ко многим)
        $this->addForeignKey(
            'fk-translation_order-user_id',
            '{{%translation_order}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Создаем внешний ключ для связи с таблицей переводчиков
        $this->addForeignKey(
            'fk-translation_order-translator_id',
            '{{%translation_order}}',
            'translator_id',
            '{{%translator}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Создаем индексы для улучшения производительности запросов
        $this->createIndex(
            'idx-translation_order-user_id',
            '{{%translation_order}}',
            'user_id'
        );

        $this->createIndex(
            'idx-translation_order-translator_id',
            '{{%translation_order}}',
            'translator_id'
        );

        $this->createIndex(
            'idx-translation_order-rental_date',
            '{{%translation_order}}',
            'rental_date'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Удаляем внешние ключи перед удалением таблицы
        $this->dropForeignKey('fk-translation_order-user_id', '{{%translation_order}}');
        $this->dropForeignKey('fk-translation_order-translator_id', '{{%translation_order}}');
        
        // Удаляем индексы
        $this->dropIndex('idx-translation_order-user_id', '{{%translation_order}}');
        $this->dropIndex('idx-translation_order-translator_id', '{{%translation_order}}');
        $this->dropIndex('idx-translation_order-rental_date', '{{%translation_order}}');
        
        // Удаляем таблицу
        $this->dropTable('{{%translation_order}}');
    }
}
