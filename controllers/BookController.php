<?php

namespace app\controllers;

use app\models\Book;
use app\models\BookSearch;
use app\models\Author;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * CRUD для книг
 */
class BookController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view'],
                        'allow' => true,
                        'roles' => ['?', '@'], // Guests and authenticated users
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'], // Only authenticated users
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('createBook') || Yii::$app->user->can('updateBook') || Yii::$app->user->can('deleteBook');
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can('createBook')) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для создания книги.');
        }

        $model = new Book();

        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->photoFile = UploadedFile::getInstance($model, 'photoFile');

            if ($model->saveWithPhoto()) {
                Yii::$app->smsService->sendBookNotifications($model);
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => Author::getAuthorsList(),
        ]);
    }

    public function actionUpdate($id)
    {
        if (!Yii::$app->user->can('updateBook')) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для редактирования книги.');
        }

        $model = $this->findModel($id);

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $model->photoFile = UploadedFile::getInstance($model, 'photoFile');

            if ($model->saveWithPhoto()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => Author::getAuthorsList(),
        ]);
    }

    public function actionDelete($id)
    {
        if (!Yii::$app->user->can('deleteBook')) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для удаления книги.');
        }

        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Book::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрошенная страница не существует.');
    }
}
