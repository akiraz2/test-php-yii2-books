<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Подписки на авторов
 */
class Subscription extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%subscriptions}}';
    }

    public function rules()
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['user_id', 'author_id'], 'integer'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^[+]?[0-9\s\-\(\)]+$/', 'message' => 'Введите корректный номер телефона'],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'author_id' => 'Автор',
            'phone' => 'Номер телефона',
            'created_at' => 'Дата подписки',
        ];
    }

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function isGuest(): bool
    {
        return $this->user_id === null;
    }

    public static function isSubscribed($userId, $authorId): bool
    {
        return self::find()
            ->where(['user_id' => $userId, 'author_id' => $authorId])
            ->exists();
    }

    public static function isPhoneSubscribed($phone, $authorId): bool
    {
        $normalizedPhone = self::normalizePhone($phone);
        return self::find()
            ->where(['phone' => $normalizedPhone, 'author_id' => $authorId])
            ->exists();
    }

    public static function normalizePhone($phone): string
    {
        return preg_replace('/[^0-9+]/', '', $phone);
    }

    public static function subscribe($userId, $authorId): bool
    {
        if (self::isSubscribed($userId, $authorId)) {
            return true;
        }

        $user = User::findOne($userId);
        if (!$user || !$user->phone) {
            return false;
        }

        $subscription = new self();
        $subscription->user_id = $userId;
        $subscription->author_id = $authorId;
        $subscription->phone = $user->phone;
        return $subscription->save();
    }

    public static function subscribeGuest($phone, $authorId)
    {
        $normalizedPhone = self::normalizePhone($phone);
        
        if (self::isPhoneSubscribed($normalizedPhone, $authorId)) {
            return ['phone' => 'Этот номер уже подписан на данного автора'];
        }

        $subscription = new self();
        $subscription->author_id = $authorId;
        $subscription->phone = $normalizedPhone;
        $subscription->user_id = null;
        
        if ($subscription->save()) {
            return true;
        }
        
        return $subscription->getErrors();
    }

    public static function unsubscribe($userId, $authorId): bool
    {
        $subscription = self::findOne([
            'user_id' => $userId, 
            'author_id' => $authorId,
        ]);
        
        if ($subscription) {
            return $subscription->delete() !== false;
        }
        
        return true;
    }

    public static function unsubscribePhone($phone, $authorId): bool
    {
        $normalizedPhone = self::normalizePhone($phone);
        $subscription = self::findOne([
            'phone' => $normalizedPhone, 
            'author_id' => $authorId,
        ]);
        
        if ($subscription) {
            return $subscription->delete() !== false;
        }
        
        return true;
    }

    public static function getSubscribersCount($authorId): int
    {
        return self::find()->where(['author_id' => $authorId])->count();
    }

    public static function getSubscriberPhones($authorId): array
    {
        return self::find()
            ->select('phone')
            ->where(['author_id' => $authorId])
            ->column();
    }
}
