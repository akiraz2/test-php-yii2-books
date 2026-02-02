<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%book_author}}`.
 * Junction table for many-to-many relation between books and authors.
 */
class m260202_145300_create_book_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book_author}}', [
            'book_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
            'PRIMARY KEY(book_id, author_id)',
        ]);

        // Creates index for column `book_id`
        $this->createIndex(
            'idx-book_author-book_id',
            '{{%book_author}}',
            'book_id'
        );

        // Creates index for column `author_id`
        $this->createIndex(
            'idx-book_author-author_id',
            '{{%book_author}}',
            'author_id'
        );

        // Add foreign key for table `{{%books}}`
        $this->addForeignKey(
            'fk-book_author-book_id',
            '{{%book_author}}',
            'book_id',
            '{{%books}}',
            'id',
            'CASCADE'
        );

        // Add foreign key for table `{{%authors}}`
        $this->addForeignKey(
            'fk-book_author-author_id',
            '{{%book_author}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Drops foreign key for table `{{%books}}`
        $this->dropForeignKey(
            'fk-book_author-book_id',
            '{{%book_author}}'
        );

        // Drops foreign key for table `{{%authors}}`
        $this->dropForeignKey(
            'fk-book_author-author_id',
            '{{%book_author}}'
        );

        // Drops index for column `book_id`
        $this->dropIndex(
            'idx-book_author-book_id',
            '{{%book_author}}'
        );

        // Drops index for column `author_id`
        $this->dropIndex(
            'idx-book_author-author_id',
            '{{%book_author}}'
        );

        $this->dropTable('{{%book_author}}');
    }
}
