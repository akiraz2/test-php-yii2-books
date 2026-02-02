<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Каталог книг';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Каталог книг</h1>

        <p class="lead">Управление книгами и авторами</p>

        <p>
            <?= Html::a('Книги', ['/book/index'], ['class' => 'btn btn-lg btn-success']) ?>
            <?= Html::a('Авторы', ['/author/index'], ['class' => 'btn btn-lg btn-primary']) ?>
        </p>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-6 mb-3">
                <h2>Книги</h2>

                <p>Управление каталогом книг. Добавляйте, редактируйте и удаляйте книги. 
                   Каждая книга может иметь несколько авторов.</p>

                <p><?= Html::a('Перейти к книгам &raquo;', ['/book/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>
            <div class="col-lg-6 mb-3">
                <h2>Авторы</h2>

                <p>Управление авторами книг. Добавляйте новых авторов и подписывайтесь на уведомления о их новых книгах.</p>

                <p><?= Html::a('Перейти к авторам &raquo;', ['/author/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Информация о доступе</h3>
                    </div>
                    <div class="card-body">
                        <?php if (Yii::$app->user->isGuest): ?>
                            <p><strong>Вы не авторизованы (Гость)</strong></p>
                            <ul>
                                <li>✓ Просмотр списка книг</li>
                                <li>✓ Просмотр списка авторов</li>
                                <li>✓ <strong>Подписка на авторов по номеру телефона (SMS-уведомления)</strong></li>
                                <li>✗ Добавление/редактирование/удаление книг и авторов</li>
                            </ul>
                            <p>
                                <?= Html::a('Войти', ['/site/login'], ['class' => 'btn btn-primary']) ?>
                                <?= Html::a('Зарегистрироваться', ['/site/signup'], ['class' => 'btn btn-success']) ?>
                            </p>
                        <?php else: ?>
                            <p><strong>Вы авторизованы как: <?= Html::encode(Yii::$app->user->identity->username) ?></strong></p>
                            <ul>
                                <li>✓ Просмотр списка книг</li>
                                <li>✓ Добавление/редактирование/удаление книг</li>
                                <li>✓ Просмотр списка авторов</li>
                                <li>✓ Добавление/редактирование/удаление авторов</li>
                                <li>✓ Подписка на авторов</li>
                            </ul>
                            <p>
                                <?= Html::a('Мои подписки', ['/author/index'], ['class' => 'btn btn-info']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
