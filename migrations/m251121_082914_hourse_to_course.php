<?php

use yii\db\Migration;

class m251121_082914_hourse_to_course extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableSchema = $this->db->getTableSchema('course');
        if (isset($tableSchema->columns['hourse'])) {
        $this->renameColumn('course', 'hourse', 'hours');
        }
        else
 $this->addColumn('course','hours',$this->smallInteger()->unsigned()->notNull()->defaultValue(10)->after('date')
);

            
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropColumn('course', 'hours');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251121_082914_hourse_to_course cannot be reverted.\n";

        return false;
    }
    */
}
