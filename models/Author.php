<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Модель автора
 */
class Author extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%authors}}';
    }

    public function rules()
    {
        return [
            [['full_name'], 'required'],
            [['full_name'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'ФИО',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
            'books' => 'Книги',
        ];
    }

    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['author_id' => 'id']);
    }

    public function getBooks()
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->viaTable('{{%book_author}}', ['author_id' => 'id']);
    }

    public function beforeDelete(): bool
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        if ($this->getBooks()->exists()) {
            $this->addError('id', 'Нельзя удалить автора, у которого есть книги.');
            return false;
        }

        return true;
    }

    public function getBooksCount(): int
    {
        return (int)$this->getBooks()->count();
    }

    public static function getAuthorsList(): array
    {
        return self::find()
            ->select(['full_name', 'id'])
            ->indexBy('id')
            ->orderBy('full_name')
            ->column();
    }
}
