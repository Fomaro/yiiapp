<?php

use yii\db\Migration;

class m251127_102051_add_to_coutse_column_image extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%course}}', 'image', $this->string()->after('description')->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%course}}', 'image');

        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251127_102051_add_to_coutse_column_image cannot be reverted.\n";

        return false;
    }
    */
}
