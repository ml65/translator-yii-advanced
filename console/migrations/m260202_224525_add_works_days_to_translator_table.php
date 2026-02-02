<?php

use yii\db\Migration;

class m260202_224525_add_works_days_to_translator_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%translator}}', 'works_weekdays', $this->boolean()->notNull()->defaultValue(1)->comment('Работает в рабочие дни'));
        $this->addColumn('{{%translator}}', 'works_weekends', $this->boolean()->notNull()->defaultValue(0)->comment('Работает в выходные'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%translator}}', 'works_weekdays');
        $this->dropColumn('{{%translator}}', 'works_weekends');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260202_224525_add_works_days_to_translator_table cannot be reverted.\n";

        return false;
    }
    */
}
