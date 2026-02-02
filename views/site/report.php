<?php

/** @var yii\web\View $this */
/** @var app\models\AuthorTopReport $model */
/** @var array<int, array{author_id: int, full_name: string, books_count: int}> $authors */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Отчет - ТОП 10 авторов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-report">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-muted">
        Выберите год, чтобы увидеть ТОП-10 авторов, выпустивших больше всего книг в этом году.
    </p>

    <div class="row">
        <div class="col-md-4">
            <?php $form = ActiveForm::begin(['method' => 'post']); ?>

            <?= $form->field($model, 'year')->dropDownList(
                $model->getAvailableYears(),
                ['prompt' => 'Выберите год']
            ) ?>

            <div class="form-group mt-3">
                <?= Html::submitButton('Показать отчет', ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <?php if ($model->year && !empty($authors)): ?>
        <div class="mt-4">
            <h4>Результаты за <?= Html::encode($model->year) ?> год:</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Автор</th>
                        <th>Количество книг</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($authors as $author): ?>
                        <tr>
                            <td><?= Html::encode($author['full_name']) ?></td>
                            <td><?= $author['books_count'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($model->year && empty($authors)): ?>
        <div class="alert alert-info mt-4">
            <strong>Нет данных!</strong> За <?= Html::encode($model->year) ?> год не найдено книг.
        </div>
    <?php endif; ?>
</div>
