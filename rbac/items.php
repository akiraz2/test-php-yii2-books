<?php

return [
    'viewBook' => [
        'type' => 2,
        'description' => 'Просмотр книги',
    ],
    'createBook' => [
        'type' => 2,
        'description' => 'Создание книги',
    ],
    'updateBook' => [
        'type' => 2,
        'description' => 'Редактирование книги',
    ],
    'deleteBook' => [
        'type' => 2,
        'description' => 'Удаление книги',
    ],
    'viewAuthor' => [
        'type' => 2,
        'description' => 'Просмотр автора',
    ],
    'createAuthor' => [
        'type' => 2,
        'description' => 'Создание автора',
    ],
    'updateAuthor' => [
        'type' => 2,
        'description' => 'Редактирование автора',
    ],
    'deleteAuthor' => [
        'type' => 2,
        'description' => 'Удаление автора',
    ],
    'subscribeAuthor' => [
        'type' => 2,
        'description' => 'Подписка на автора',
    ],
    'user' => [
        'type' => 1,
        'description' => 'Пользователь',
        'children' => [
            'viewBook',
            'createBook',
            'updateBook',
            'deleteBook',
            'viewAuthor',
            'createAuthor',
            'updateAuthor',
            'deleteAuthor',
        ],
    ],
    'guest' => [
        'type' => 1,
        'description' => 'Гость',
        'children' => [
            'viewBook',
            'viewAuthor',
        ],
    ],
];
