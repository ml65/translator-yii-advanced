<?php

use yii\db\Migration;

class m260202_225703_add_title_and_language_to_translation_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%translation_order}}', 'title', $this->string()->notNull()->comment('Тема перевода'));
        $this->addColumn('{{%translation_order}}', 'language', $this->string()->notNull()->comment('Язык перевода'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%translation_order}}', 'title');
        $this->dropColumn('{{%translation_order}}', 'language');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260202_225703_add_title_and_language_to_translation_order_table cannot be reverted.\n";

        return false;
    }
    */
}
