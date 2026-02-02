<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscriptions}}`.
 */
class m260202_150000_create_subscriptions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscriptions}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx-subscriptions-user_id', '{{%subscriptions}}', 'user_id');
        $this->createIndex('idx-subscriptions-author_id', '{{%subscriptions}}', 'author_id');
        $this->createIndex('idx-subscriptions-phone', '{{%subscriptions}}', 'phone');

        $this->addForeignKey(
            'fk-subscriptions-author_id',
            '{{%subscriptions}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE'
        );

        // user_id NULL для гостей, phone уникален в рамках автора
        $this->createIndex(
            'idx-subscriptions-unique-phone',
            '{{%subscriptions}}',
            ['phone', 'author_id'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-subscriptions-author_id', '{{%subscriptions}}');
        $this->dropIndex('idx-subscriptions-unique-phone', '{{%subscriptions}}');
        $this->dropIndex('idx-subscriptions-phone', '{{%subscriptions}}');
        $this->dropIndex('idx-subscriptions-author_id', '{{%subscriptions}}');
        $this->dropIndex('idx-subscriptions-user_id', '{{%subscriptions}}');

        $this->dropTable('{{%subscriptions}}');
    }
}
