<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Author $model */
/** @var bool $isSubscribed */
/** @var app\models\SubscriptionForm $subscriptionForm */

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('updateAuthor')): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('deleteAuthor')): ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name',
            [
                'label' => 'Количество книг',
                'value' => $model->getBooksCount(),
            ],
            'created_at',
            'updated_at',
        ],
    ]) ?>

    <hr>

    <h3>Книги автора</h3>
    <?php if ($model->books): ?>
        <ul>
            <?php foreach ($model->books as $book): ?>
                <li><?= Html::a(Html::encode($book->title), ['/book/view', 'id' => $book->id]) ?> (<?= $book->year ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>У этого автора пока нет книг.</p>
    <?php endif; ?>

    <hr>

    <h3>Подписка на новые книги</h3>
    
    <?php if (!Yii::$app->user->isGuest && $isSubscribed): ?>
        <div class="alert alert-info">
            <p>Вы подписаны на уведомления о новых книгах этого автора.</p>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <?php if (Yii::$app->user->isGuest): ?>
                    <h5 class="card-title">Подписка по SMS</h5>
                    <p class="card-text">Введите ваш номер телефона, чтобы получать уведомления о новых книгах этого автора.</p>
                    
                    <?php $form = ActiveForm::begin([
                        'action' => ['subscribe', 'id' => $model->id],
                        'method' => 'post',
                    ]); ?>
                    
                    <?= $form->field($subscriptionForm, 'author_id')->hiddenInput()->label(false) ?>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <?= $form->field($subscriptionForm, 'phone')->textInput([
                                'placeholder' => '+7 (999) 123-45-67',
                                'maxlength' => 20,
                            ])->label(false) ?>
                        </div>
                        <div class="col-md-4">
                            <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
                        </div>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                    
                    <p class="text-muted mt-2">
                        <small>Уже есть аккаунт? <?= Html::a('Войдите', ['/site/login']) ?> для управления подписками.</small>
                    </p>
                <?php else: ?>
                    <p>Подпишитесь на этого автора, чтобы получать уведомления о его новых книгах.</p>
                    <?= Html::a('Подписаться на новые книги', ['subscribe', 'id' => $model->id], [
                        'class' => 'btn btn-success',
                        'data' => [
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

</div>
