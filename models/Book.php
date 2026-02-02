<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * Модель книги
 */
class Book extends ActiveRecord
{
    public $photoFile;

    public static function tableName(): string
    {
        return '{{%books}}';
    }

    public function rules()
    {
        return [
            [['title'], 'required'],
            [['year'], 'integer'],
            [['description'], 'string'],
            [['title', 'photo'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 17],
            [['isbn'], 'unique'],
            [['photoFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif'],
            [['authorIds'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'photo' => 'Фото',
            'photoFile' => 'Фото главной страницы',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
            'authors' => 'Авторы',
        ];
    }

    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    private $_authorIds;

    public function getAuthorIds(): array
    {
        if ($this->_authorIds === null && !$this->isNewRecord) {
            $this->_authorIds = $this->getAuthors()->select('id')->column();
        }
        return $this->_authorIds ?? [];
    }

    public function setAuthorIds($ids)
    {
        $this->_authorIds = is_array($ids) ? $ids : [];
    }

    public function saveWithPhoto(): bool
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($this->photoFile && !$this->uploadPhoto()) {
                $transaction->rollBack();
                return false;
            }

            if (!$this->save(false)) {
                $transaction->rollBack();
                return false;
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            return false;
        }
    }

    private function uploadPhoto(): bool
    {
        if (!$this->photoFile instanceof UploadedFile) {
            return false;
        }

        $uploadPath = Yii::getAlias('@webroot/uploads/books');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $fileName = Yii::$app->security->generateRandomString(16) . '.' . $this->photoFile->extension;
        $filePath = $uploadPath . '/' . $fileName;

        if (!$this->photoFile->saveAs($filePath)) {
            return false;
        }

        $this->deleteOldPhoto();
        $this->photo = 'uploads/books/' . $fileName;
        return true;
    }

    public function deleteOldPhoto(): void
    {
        if ($this->photo && file_exists(Yii::getAlias('@webroot/' . $this->photo))) {
            unlink(Yii::getAlias('@webroot/' . $this->photo));
        }
    }

    public function getPhotoUrl(): ?string
    {
        return $this->photo ? '/' . $this->photo : null;
    }

    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);
        $this->saveAuthors();
    }

    private function saveAuthors(): void
    {
        if ($this->_authorIds === null) {
            return;
        }

        $authorIds = array_filter((array)$this->_authorIds);
        BookAuthor::deleteAll(['book_id' => $this->id]);

        foreach ($authorIds as $authorId) {
            $bookAuthor = new BookAuthor();
            $bookAuthor->book_id = $this->id;
            $bookAuthor->author_id = (int)$authorId;
            $bookAuthor->save();
        }
    }

    public function beforeDelete(): bool
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        $this->deleteOldPhoto();
        BookAuthor::deleteAll(['book_id' => $this->id]);

        return true;
    }

    public function getAuthorsString(): string
    {
        $authors = $this->authors;
        $names = array_map(fn($a) => $a->full_name, $authors);
        return implode(', ', $names);
    }
}
