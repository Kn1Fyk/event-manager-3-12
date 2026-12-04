<?php

return [
    'after' => 'Поле «:attribute» має містити дату пізнішу за «:date».',
    'after_or_equal' => 'Поле «:attribute» має містити дату не ранішу за «:date».',
    'confirmed' => 'Підтвердження поля «:attribute» не збігається.',
    'date_format' => 'Поле «:attribute» не відповідає формату :format.',
    'email' => 'Поле «:attribute» має містити коректну адресу електронної пошти.',
    'exists' => 'Вибране значення поля «:attribute» не існує.',
    'image' => 'Файл «:attribute» має бути зображенням.',
    'in' => 'Вибране значення поля «:attribute» неприпустиме.',
    'integer' => 'Поле «:attribute» має бути цілим числом.',
    'max' => [
        'file' => 'Файл «:attribute» не може бути більшим за :max КБ.',
        'numeric' => 'Поле «:attribute» не може бути більшим за :max.',
        'string' => 'Поле «:attribute» не може містити більше :max символів.',
    ],
    'mimes' => 'Файл «:attribute» має бути одного з типів: :values.',
    'min' => [
        'file' => 'Файл «:attribute» має бути не меншим за :min КБ.',
        'numeric' => 'Поле «:attribute» має бути не меншим за :min.',
        'string' => 'Поле «:attribute» має містити щонайменше :min символів.',
    ],
    'required' => 'Поле «:attribute» є обов’язковим.',
    'string' => 'Поле «:attribute» має бути рядком.',
    'unique' => 'Таке значення поля «:attribute» вже використовується.',
    'uploaded' => 'Не вдалося завантажити файл «:attribute».',

    'custom' => [
        'starts_at' => ['after' => 'Дата початку має бути в майбутньому.'],
    ],

    'attributes' => [
        'title' => 'Назва',
        'description' => 'Опис',
        'category_id' => 'Категорія',
        'starts_at' => 'Початок',
        'ends_at' => 'Завершення',
        'capacity' => 'Місць',
        'status' => 'Статус',
        'image' => 'Зображення',
        'name' => 'Ім’я',
        'email' => 'Email',
        'password' => 'Пароль',
        'q' => 'Назва',
        'category' => 'Категорія',
        'from' => 'Від',
        'to' => 'До',
    ],
];
