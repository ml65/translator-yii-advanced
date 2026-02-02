<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [
        'gii' => [
            'class' => \yii\gii\Module::class,
            // Опциональные настройки:
            'allowedIPs' => ['127.0.0.1', '::1', '192.168.0.*'], // IP для доступа
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => [
                'name' => '_identity-backend',
                'httpOnly' => true,
                'expire' => time() + 2592000, // 30 дней для "Запомнить меня"
            ],
            'authTimeout' => 1800, // 30 минут бездействия
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
            // Таймаут сессии в секундах (30 минут бездействия)
            'timeout' => 1800,
            // Использовать cookies только через HTTPS (для production)
            'cookieParams' => [
                'lifetime' => 0, // Сессия до закрытия браузера (для session_set_cookie_params используется lifetime)
                'httpOnly' => true,
                'secure' => false, // Установить true для HTTPS
            ],
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@app/views' => [
                        '@app/views',  // Сначала ищем в backend/views
                        '@vendor/hail812/yii2-adminlte3/src/views'  // Потом в vendor как fallback
                    ]
                ],
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        /*
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
        */
    ],
    'params' => $params,
];
