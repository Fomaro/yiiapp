<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%course}}`.
 */
class m251121_063133_create_course_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('course', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'description' => $this->text()->notNull(),
            'price' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey(
            'fk-course-category_id',
            'course',
            'category_id',
            'category',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%course}}');
        $this->dropForeignKey(
            'fk-course-category_id',
            'course'
        );
        $this->dropTable('course');
    }
}
