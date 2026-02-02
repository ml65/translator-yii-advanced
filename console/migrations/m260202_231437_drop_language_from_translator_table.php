<?php

use yii\db\Migration;

/**
 * Handles the dropping of table `{{%language_from_translator}}`.
 */
class m260202_231437_drop_language_from_translator_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%translator}}', 'language');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%translator}}', 'language', $this->string()->notNull());
    }
}
