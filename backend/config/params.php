<?php

return [
    'adminEmail' => 'admin@example.com',
    
    // Настройки AdminLTE3 плагинов
    'hail812/yii2-adminlte3' => [
        'pluginMap' => [
            'sweetalert2' => [
                'css' => 'sweetalert2-theme-bootstrap-4/bootstrap-4.min.css',
                'js' => 'sweetalert2/sweetalert2.min.js'
            ],
            'toastr' => [
                'css' => ['toastr/toastr.min.css'],
                'js' => ['toastr/toastr.min.js']
            ],
            'icheck-bootstrap' => [
                'css' => ['icheck-bootstrap/icheck-bootstrap.min.css'],
            ],
            'fontawesome' => [
                'css' => ['fontawesome-free/css/all.min.css'],
            ],
            // Добавьте другие плагины по необходимости
            // 'datatables' => [
            //     'css' => ['datatables-bs4/css/dataTables.bootstrap4.min.css'],
            //     'js' => ['datatables-bs4/js/dataTables.bootstrap4.min.js']
            // ],
        ],
    ],
    
    // Меню админ-панели
    'adminMenu' => [
        ['label' => 'Главная', 'url' => ['site/index'], 'icon' => 'home'],
        ['label' => 'УПРАВЛЕНИЕ', 'header' => true],
        ['label' => 'Переводчики', 'url' => ['translator/index'], 'icon' => 'users'],
        ['label' => 'Языки перевода', 'url' => ['language/index'], 'icon' => 'language'],
        ['label' => 'Заказы', 'url' => ['translation-order/index'], 'icon' => 'shopping-cart'],
        ['label' => 'ИНСТРУМЕНТЫ', 'header' => true],
        ['label' => 'Gii', 'icon' => 'file-code', 'url' => ['/gii'], 'target' => '_blank', 'visible' => !YII_ENV_PROD],
        ['label' => 'Debug', 'icon' => 'bug', 'url' => ['/debug'], 'target' => '_blank', 'visible' => !YII_ENV_PROD],
    ],
];
