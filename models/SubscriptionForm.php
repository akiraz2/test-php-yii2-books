<?php

namespace app\models;

use yii\base\Model;

/**
 * Subscription form for guests
 */
class SubscriptionForm extends Model
{
    public $phone;
    public $author_id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone', 'author_id'], 'required'],
            [['author_id'], 'integer'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^[+]?[0-9\s\-\(\)]+$/', 'message' => 'Введите корректный номер телефона'],
            [['phone'], 'validatePhone'],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'phone' => 'Номер телефона',
            'author_id' => 'Автор',
        ];
    }

    /**
     * Validate phone - check if already subscribed
     * @param string $attribute
     * @param array $params
     */
    public function validatePhone($attribute, $params)
    {
        if (!$this->hasErrors()) {
            if (Subscription::isPhoneSubscribed($this->phone, $this->author_id)) {
                $this->addError($attribute, 'Этот номер телефона уже подписан на данного автора.');
            }
        }
    }

    /**
     * Subscribe
     * @return bool|array true on success, array of errors on failure
     */
    public function subscribe()
    {
        if ($this->validate()) {
            return Subscription::subscribeGuest($this->phone, $this->author_id);
        }
        return false;
    }
}
