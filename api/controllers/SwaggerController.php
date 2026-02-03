<?php

namespace api\controllers;

use OpenApi\Generator;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class SwaggerController extends Controller
{
    /**
     * Отключаем layout, так как view содержит полный HTML
     */
    public $layout = false;

    /**
     * Отображает Swagger UI
     */
    public function actionIndex()
    {
        // Устанавливаем формат HTML, так как по умолчанию в API установлен JSON
        Yii::$app->response->format = Response::FORMAT_HTML;
        return $this->render('index');
    }

    /**
     * Возвращает JSON схему OpenAPI
     */
    public function actionJson()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        // Создаем схему OpenAPI вручную, так как генератор не может правильно обработать аннотации в Yii2 контроллерах
        return [
            'openapi' => '3.0.0',
            'info' => [
                'title' => 'Translation Service API',
                'version' => '1.0.0',
                'description' => 'API для проверки доступности переводчиков',
            ],
            'servers' => [
                [
                    'url' => 'http://api.test',
                    'description' => 'API Server',
                ],
            ],
            'paths' => [
                '/translator/check-availability' => [
                    'get' => [
                        'operationId' => 'checkAvailability',
                        'summary' => 'Проверка доступности переводчиков',
                        'description' => 'Проверяет наличие свободных переводчиков для указанного языка и даты',
                        'tags' => ['Translators'],
                        'parameters' => [
                            [
                                'name' => 'language_id',
                                'in' => 'query',
                                'required' => true,
                                'description' => 'ID языка',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1,
                                ],
                            ],
                            [
                                'name' => 'date',
                                'in' => 'query',
                                'required' => true,
                                'description' => 'Дата в формате YYYY-MM-DD',
                                'schema' => [
                                    'type' => 'string',
                                    'format' => 'date',
                                    'example' => '2024-02-15',
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Успешный ответ',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'required' => ['status', 'message', 'data'],
                                            'properties' => [
                                                'status' => [
                                                    'type' => 'string',
                                                    'example' => 'success',
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Список переводчиков готов',
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'required' => ['available_count'],
                                                    'properties' => [
                                                        'available_count' => [
                                                            'type' => 'integer',
                                                            'example' => 3,
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            '400' => [
                                'description' => 'Неверные параметры запроса',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'required' => ['status', 'message'],
                                            'properties' => [
                                                'status' => [
                                                    'type' => 'string',
                                                    'example' => 'error',
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Неверные параметры запроса',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Язык не найден',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'required' => ['status', 'message'],
                                            'properties' => [
                                                'status' => [
                                                    'type' => 'string',
                                                    'example' => 'error',
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Язык не найден',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'components' => [],
        ];
    }
}

