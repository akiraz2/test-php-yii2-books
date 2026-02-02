<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $email;
    public $phone;
    public $password;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже зарегистрирован.'],

            ['phone', 'trim'],
            ['phone', 'string', 'max' => 20],
            ['phone', 'match', 'pattern' => '/^[+]?[0-9\s\-\(\)]+$/', 'message' => 'Введите корректный номер телефона'],
            ['phone', 'unique', 'targetClass' => User::class, 'message' => 'Этот номер телефона уже зарегистрирован.'],

            ['password', 'required'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'email' => 'Email',
            'phone' => 'Телефон (необязательно)',
            'password' => 'Пароль',
        ];
    }

    /**
     * Signs user up.
     *
     * @return User|null whether the creating new account was successful
     */
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->email = $this->email;
        $user->phone = $this->phone ? preg_replace('/[^0-9+]/', '', $this->phone) : null;
        $user->setPassword($this->password);
        $user->generateAuthKey();

        if ($user->save()) {
            // Assign user role
            $user->assignRole('user');
            return $user;
        }

        return null;
    }
}
