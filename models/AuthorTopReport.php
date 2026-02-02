<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Модель отчета ТОП-10 авторов по количеству книг за год
 */
class AuthorTopReport extends Model
{
    public $year;

    /**
     * @return array<int, array{author_id: int, full_name: string, books_count: int}>
     */
    public function getTopAuthors(): array
    {
        if (!$this->year) {
            return [];
        }

        return Yii::$app->db->createCommand('SELECT authors.id,  authors.full_name, COUNT(books.id) AS books_count FROM authors '
            . 'INNER JOIN book_author ON book_author.author_id = authors.id INNER JOIN books ON books.id = book_author.book_id WHERE books.year = :year '
            . 'GROUP BY authors.id, authors.full_name ORDER BY books_count DESC LIMIT 10', ['year' => $this->year])
            ->queryAll();
    }

    /**
     * Получает список всех годов, за которые есть книги
     * @return array<int, int>
     */
    public function getAvailableYears(): array
    {
        $years = Yii::$app->db->createCommand(''
            . 'SELECT DISTINCT year FROM books '
            . 'WHERE year IS NOT NULL '
            . 'ORDER BY year DESC')
            ->queryColumn();

        return array_combine($years, $years);
    }

    public function rules(): array
    {
        return [
            ['year', 'integer'],
            ['year', 'required', 'message' => 'Выберите год'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'year' => 'Год выпуска',
        ];
    }
}
