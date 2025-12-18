<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // Для локальной разработки

$news = [
    [
        'id' => 1,
        'title' => 'ЗАПУСК НОВОГО СПУТНИКА',
        'image' => 'https://avatars.mds.yandex.net/i?id=02e3e552a82968de8bc500e5b20962e3f4dcfd31-17806471-images-thumbs&n=13',
        'preview' => 'Сегодня успешно запущен новый спутник для мониторинга климата.'
    ],
    [
        'id' => 2,
        'title' => 'ОТКРЫТИЕ МЕЖДУНАРОДНЫХ ВЫСТАВОК',
        'image' => 'https://avatars.mds.yandex.net/i?id=ec817b2c46e26d37461165a12198cb5f5b20f400-10868638-images-thumbs&n=13',
        'preview' => 'В Москве открылась международная выставка современного искусства.'
    ],
    [
        'id' => 3,
        'title' => 'РОССИЯНЕ СТАВЯТ НОВЫЕ РЕКОРДЫ',
        'image' => 'https://avatars.mds.yandex.net/i?id=6c3ea433ccb6f9fd086160f081bc0824be8f2b52-4080151-images-thumbs&n=13',
        'preview' => 'Российский спортсмен установил мировой рекорд на чемпионате мира.'
    ]
];

echo json_encode($news, JSON_UNESCAPED_UNICODE);