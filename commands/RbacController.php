<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\User;

/**
 * RBAC initialization command
 */
class RbacController extends Controller
{
    /**
     * Initialize RBAC roles and permissions
     */
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        // Add permissions for books
        $viewBook = $auth->createPermission('viewBook');
        $viewBook->description = 'Просмотр книги';
        $auth->add($viewBook);

        $createBook = $auth->createPermission('createBook');
        $createBook->description = 'Создание книги';
        $auth->add($createBook);

        $updateBook = $auth->createPermission('updateBook');
        $updateBook->description = 'Редактирование книги';
        $auth->add($updateBook);

        $deleteBook = $auth->createPermission('deleteBook');
        $deleteBook->description = 'Удаление книги';
        $auth->add($deleteBook);

        // Add permissions for authors
        $viewAuthor = $auth->createPermission('viewAuthor');
        $viewAuthor->description = 'Просмотр автора';
        $auth->add($viewAuthor);

        $createAuthor = $auth->createPermission('createAuthor');
        $createAuthor->description = 'Создание автора';
        $auth->add($createAuthor);

        $updateAuthor = $auth->createPermission('updateAuthor');
        $updateAuthor->description = 'Редактирование автора';
        $auth->add($updateAuthor);

        $deleteAuthor = $auth->createPermission('deleteAuthor');
        $deleteAuthor->description = 'Удаление автора';
        $auth->add($deleteAuthor);

        // Add permission for subscription
        $subscribeAuthor = $auth->createPermission('subscribeAuthor');
        $subscribeAuthor->description = 'Подписка на автора';
        $auth->add($subscribeAuthor);

        // Create "user" role
        $user = $auth->createRole('user');
        $user->description = 'Пользователь';
        $auth->add($user);

        // Assign permissions to "user" role
        $auth->addChild($user, $viewBook);
        $auth->addChild($user, $createBook);
        $auth->addChild($user, $updateBook);
        $auth->addChild($user, $deleteBook);
        $auth->addChild($user, $viewAuthor);
        $auth->addChild($user, $createAuthor);
        $auth->addChild($user, $updateAuthor);
        $auth->addChild($user, $deleteAuthor);
        // subscribeAuthor is available to everyone without RBAC check

        // Create "guest" role (non-authenticated users)
        $guest = $auth->createRole('guest');
        $guest->description = 'Гость';
        $auth->add($guest);

        // Assign view permissions to "guest" role
        $auth->addChild($guest, $viewBook);
        $auth->addChild($guest, $viewAuthor);
        // Note: subscribe is available to everyone without RBAC check

        echo "RBAC initialized successfully!\n";
    }

    /**
     * Create test user
     * @param string $email
     * @param string $password
     */
    public function actionCreateUser($email = 'admin@example.com', $password = 'admin')
    {
        $user = User::findByEmail($email);
        if ($user) {
            echo "User with email '$email' already exists.\n";
            return;
        }

        $user = new User();
        $user->email = $email;
        $user->phone = null;
        $user->setPassword($password);
        $user->generateAuthKey();
        $user->status = User::STATUS_ACTIVE;

        if ($user->save()) {
            // Assign user role
            $user->assignRole('user');
            echo "User '$email' created successfully with password '$password'.\n";
        } else {
            echo "Error creating user:\n";
            print_r($user->getErrors());
        }
    }

    /**
     * Assign role to user
     * @param string $email
     * @param string $roleName
     */
    public function actionAssignRole($email, $roleName)
    {
        $user = User::findByEmail($email);
        if (!$user) {
            echo "User with email '$email' not found.\n";
            return;
        }

        $auth = Yii::$app->authManager;
        $role = $auth->getRole($roleName);
        if (!$role) {
            echo "Role '$roleName' not found.\n";
            return;
        }

        $auth->assign($role, $user->id);
        echo "Role '$roleName' assigned to user '$email'.\n";
    }
}
