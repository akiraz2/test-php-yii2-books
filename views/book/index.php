<?php

use app\models\Book;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('createBook')): ?>
            <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
        <?= Html::a('Авторы', ['/author/index'], ['class' => 'btn btn-info']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'layout' => "<div class='row'>{items}</div>\n{pager}",
        'itemOptions' => ['class' => 'col-lg-3 col-md-4 col-sm-6 mb-4'],
        'itemView' => function ($model, $key, $index, $widget) {
            /** @var Book $model */
            $authorsHtml = [];
            foreach ($model->authors as $author) {
                $authorsHtml[] = Html::a(
                    Html::encode($author->full_name),
                    ['/author/view', 'id' => $author->id],
                    ['class' => 'text-decoration-none']
                );
            }
            
            $photoUrl = $model->photo ? $model->getPhotoUrl() : '/images/no-image.png.svg';
            
            return Html::tag('div', 
                Html::a(
                    Html::img($photoUrl, [
                        'class' => 'card-img-top',
                        'alt' => Html::encode($model->title),
                        'style' => 'height: 250px; object-fit: cover;'
                    ]),
                    ['view', 'id' => $model->id],
                    ['class' => 'text-decoration-none']
                ) .
                Html::tag('div',
                    Html::tag('h5', 
                        Html::a(
                            Html::encode($model->title), 
                            ['view', 'id' => $model->id],
                            ['class' => 'text-decoration-none text-dark']
                        ), 
                        ['class' => 'card-title']
                    ) .
                    Html::tag('p', 
                        '<strong>Авторы:</strong> ' . ($authorsHtml ? implode(', ', $authorsHtml) : 'Не указаны'),
                        ['class' => 'card-text mb-1']
                    ) .
                    ($model->year ? Html::tag('p', '<strong>Год:</strong> ' . Html::encode($model->year), ['class' => 'card-text mb-1']) : '') .
                    ($model->isbn ? Html::tag('p', '<strong>ISBN:</strong> ' . Html::encode($model->isbn), ['class' => 'card-text text-muted small']) : ''),
                    ['class' => 'card-body']
                ),
                ['class' => 'card h-100 shadow-sm']
            );
        },
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager',
        ],
    ]) ?>

    <?php Pjax::end(); ?>

</div>
