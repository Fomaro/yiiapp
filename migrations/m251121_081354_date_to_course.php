<?php

use yii\db\Migration;

class m251121_081354_date_to_course extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('course', 'date', $this->date()->notNull()->defaultValue('1970-01-01')->after('description'));
        $this->alterColumn('course', 'date', $this->date()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('course', 'date');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251121_081354_date_to_course cannot be reverted.\n";

        return false;
    }
    */
}
