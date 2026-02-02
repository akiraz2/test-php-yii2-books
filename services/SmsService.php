<?php

namespace app\services;

use app\jobs\SendBookSmsJob;
use Yii;
use yii\base\Component;
use yii\httpclient\Client;

/**
 * SMSC.ru SMS сервис
 */
class SmsService extends Component
{
    public $apiKey;
    public $apiUrl = 'https://smsc.ru/rest/send/';
    public $sender;
    public $enabled = true;

    private $_client;

    public function init()
    {
        parent::init();
        $this->_client = new Client([
            'baseUrl' => $this->apiUrl,
            //'transport' => 'yii\httpclient\CurlTransport',
        ]);
    }

    public function send($phone, $message)
    {
        return $this->sendBulk([$phone], $message);
    }

    public function sendBulk(array $phones, $message)
    {
        if (empty($phones) || empty($message)) {
            return false;
        }

        $normalizedPhones = array_map(fn($p) => preg_replace('/[^0-9+]/', '', $p), $phones);

        // Убираем дубликаты и пустые значения
        $normalizedPhones = array_unique(array_filter($normalizedPhones));

        if (empty($normalizedPhones)) {
            return false;
        }

        $phonesString = implode(',', $normalizedPhones);

        $params = [
            'apikey' => $this->apiKey,
            'phones' => $phonesString,
            'mes' => $message,
        ];

        if ($this->sender) {
            $params['sender'] = $this->sender;
        }

        try {
            $response = $this->_client->createRequest()
                ->setMethod('POST')
                ->setFormat(Client::FORMAT_JSON)
                ->setData($params)
                ->send();

            if ($response->isOk) {
                $result = $response->data;
                if (isset($result['error'])) {
                    Yii::error('SMS send error: ' . $result['error'], 'sms');
                    return false;
                }
                
                return $result;
            } else {
                Yii::error('SMS send failed. Status: ' . $response->statusCode . ', Content: ' . $response->content, 'sms');
                return false;
            }
        } catch (\Exception $e) {
            Yii::error('SMS send exception: ' . $e->getMessage(), 'sms');
            return false;
        }
    }

    /**
     * Отправка уведомлений о новой книге через очередь (асинхронно)
     */
    public function sendBookNotifications(\app\models\Book $book): void
    {
        if (!$this->enabled || empty($this->apiKey)) {
            return;
        }

        $authors = $book->authors;
        if (empty($authors)) {
            return;
        }

        $totalSubscribers = 0;

        foreach ($authors as $author) {
            $phones = \app\models\Subscription::getSubscriberPhones($author->id);
            if (empty($phones)) {
                continue;
            }

            $totalSubscribers += count($phones);

            // Разбиваем телефоны на батчи по 100 штук для каждого job
            $batches = array_chunk($phones, 100);
            foreach ($batches as $batch) {
                $job = new SendBookSmsJob([
                    'bookId' => $book->id,
                    'authorId' => $author->id,
                    'phones' => $batch,
                    'authorName' => $author->full_name,
                    'bookTitle' => $book->title,
                ]);
                Yii::$app->queue->push($job);
            }
        }

        if ($totalSubscribers > 0) {
            Yii::$app->session->addFlash('info', "SMS уведомления поставлены в очередь для {$totalSubscribers} подписчиков");
        }
    }
}
