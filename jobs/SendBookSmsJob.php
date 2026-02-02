<?php

namespace app\jobs;

use app\services\SmsService;
use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;

/**
 * Job для асинхронной отправки SMS уведомлений о новой книге
 */
class SendBookSmsJob extends BaseObject implements JobInterface
{
    /** @var int ID книги */
    public $bookId;

    /** @var int ID автора */
    public $authorId;

    /** @var string[] Список телефонов подписчиков */
    public $phones;

    /** @var string Имя автора */
    public $authorName;

    /** @var string Название книги */
    public $bookTitle;

    public function execute($queue)
    {
        if (empty($this->phones)) {
            return;
        }

        /** @var SmsService $smsService */
        $smsService = Yii::$app->smsService;

        $message = "Новая книга!\n{$this->authorName} - \"{$this->bookTitle}\"\nУже в продаже!";
        $result = $smsService->sendBulk($this->phones, mb_strcut($message, 0, 500));

        if ($result !== false) {
            Yii::info("SMS sent for book {$this->bookId}, author {$this->authorId}, count: " . count($this->phones), 'sms');
        } else {
            Yii::error("SMS failed for book {$this->bookId}, author {$this->authorId}", 'sms');
            // При ошибке можно выбросить исключение для повторной попытки
            // throw new \Exception('SMS send failed');
        }
    }
}
