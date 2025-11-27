<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "course".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string $date
 * @property int $price
 * @property int $category_id
 * @property int $hours
 *
 * @property Category $category
 */
class Course extends \yii\db\ActiveRecord
{
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course';
    }

    /**
     * {@inheritdoc}
     */
public function rules()
{
    return [
        [['title', 'description', 'date', 'price', 'category_id'], 'required'],
        [['description'], 'string'],
        [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg, webp', 'skipOnEmpty' => true, 'checkExtensionByMimeType' => false],
        [['date'], 'safe'],
        [['price', 'category_id'], 'integer'],
        [['title'], 'string', 'max' => 255],
        [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
    ];
}

    public function uploadImage()
    {
        if($this->imageFile){
            $path = 'uploads/course/' . time() . '_' . $this->imageFile->baseName . '.'
            . $this->imageFile->extension;

            if($this->imageFile->saveAs($path)){
                $this->image = $path;
                return true;
            }
            return false;
        }
    }


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'hours' => 'Количество часов',
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'date' => 'Date',
            'price' => 'Price',
            'category_id' => 'Category ID',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

}
