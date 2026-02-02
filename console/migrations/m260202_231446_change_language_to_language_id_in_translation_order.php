<?php

use yii\db\Migration;

class m260202_231446_change_language_to_language_id_in_translation_order extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Удаляем старое поле language
        $this->dropColumn('{{%translation_order}}', 'language');
        
        // Добавляем новое поле language_id
        $this->addColumn('{{%translation_order}}', 'language_id', $this->integer()->notNull()->comment('ID языка перевода'));
        
        // Создаем внешний ключ для связи с таблицей языков
        $this->addForeignKey(
            'fk-translation_order-language_id',
            '{{%translation_order}}',
            'language_id',
            '{{%language}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
        
        // Создаем индекс для улучшения производительности
        $this->createIndex(
            'idx-translation_order-language_id',
            '{{%translation_order}}',
            'language_id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Удаляем внешний ключ и индекс
        $this->dropForeignKey('fk-translation_order-language_id', '{{%translation_order}}');
        $this->dropIndex('idx-translation_order-language_id', '{{%translation_order}}');
        
        // Удаляем поле language_id
        $this->dropColumn('{{%translation_order}}', 'language_id');
        
        // Восстанавливаем старое поле language
        $this->addColumn('{{%translation_order}}', 'language', $this->string()->notNull()->comment('Язык перевода'));
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260202_231446_change_language_to_language_id_in_translation_order cannot be reverted.\n";

        return false;
    }
    */
}
