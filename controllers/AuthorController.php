<?php

namespace app\controllers;

use app\models\Author;
use app\models\AuthorSearch;
use app\models\Subscription;
use app\models\SubscriptionForm;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * CRUD для авторов
 */
class AuthorController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'subscribe'],
                        'allow' => true,
                        'roles' => ['?', '@'],
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('createAuthor') || Yii::$app->user->can('updateAuthor') || Yii::$app->user->can('deleteAuthor');
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'subscribe' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new AuthorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $isSubscribed = false;

        if (!Yii::$app->user->isGuest) {
            $isSubscribed = Subscription::isSubscribed(Yii::$app->user->id, $id);
        }

        // Create subscription form for guests
        $subscriptionForm = new SubscriptionForm();
        $subscriptionForm->author_id = $id;

        return $this->render('view', [
            'model' => $model,
            'isSubscribed' => $isSubscribed,
            'subscriptionForm' => $subscriptionForm,
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can('createAuthor')) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для создания автора.');
        }

        $model = new Author();

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        if (!Yii::$app->user->can('updateAuthor')) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для редактирования автора.');
        }

        $model = $this->findModel($id);

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        if (!Yii::$app->user->can('deleteAuthor')) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для удаления автора.');
        }

        $model = $this->findModel($id);
        
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', 'Нельзя удалить автора, у которого есть книги.');
        }

        return $this->redirect(['index']);
    }

    public function actionSubscribe($id)
    {
        $author = $this->findModel($id);

        // For authenticated users
        if (!Yii::$app->user->isGuest) {
            if (Subscription::isSubscribed(Yii::$app->user->id, $id)) {
                Yii::$app->session->setFlash('info', 'Вы уже подписаны на этого автора.');
            } elseif (Subscription::subscribe(Yii::$app->user->id, $id)) {
                Yii::$app->session->setFlash('success', 'Вы успешно подписались на автора "' . $author->full_name . '". Вы будете получать уведомления о новых книгах этого автора.');
            } else {
                Yii::$app->session->setFlash('error', 'Не удалось подписаться на автора.');
            }
            return $this->redirect(['view', 'id' => $id]);
        }

        // For guests - process phone from form
        $form = new SubscriptionForm();
        
        if ($form->load(Yii::$app->request->post()) && $form->validate()) {
            $result = $form->subscribe();
            
            if ($result === true) {
                Yii::$app->session->setFlash('success', 'Вы успешно подписались на уведомления о новых книгах автора "' . $author->full_name . '". Уведомления будут отправляться на номер: ' . $form->phone);
            } else {
                $errors = is_array($result) ? implode(', ', $result) : 'Неизвестная ошибка';
                Yii::$app->session->setFlash('error', 'Не удалось подписаться: ' . $errors);
            }
        } else {
            Yii::$app->session->setFlash('error', 'Пожалуйста, введите корректный номер телефона.');
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    protected function findModel($id)
    {
        if (($model = Author::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрошенная страница не существует.');
    }
}
