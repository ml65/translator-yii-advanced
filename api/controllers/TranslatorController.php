<?php

namespace api\controllers;

use common\modules\translator\services\TranslatorAvailabilityService;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Translation Service API",
 *     version="1.0.0",
 *     description="API для проверки доступности переводчиков"
 * )
 * @OA\Server(
 *     url="http://api.test",
 *     description="API Server"
 * )
 */
class TranslatorController extends Controller
{
    /**
     * Проверка доступности переводчиков
     * 
     * @OA\PathItem(
     *     path="/translator/check-availability",
     *     @OA\Get(
     *         operationId="checkAvailability",
     *         summary="Проверка доступности переводчиков",
     *         description="Проверяет наличие свободных переводчиков для указанного языка и даты",
     *         tags={"Translators"},
     *         @OA\Parameter(
     *             name="language_id",
     *             in="query",
     *             required=true,
     *             description="ID языка",
     *             @OA\Schema(type="integer", example=1)
     *         ),
     *         @OA\Parameter(
     *             name="date",
     *             in="query",
     *             required=true,
     *             description="Дата в формате YYYY-MM-DD",
     *             @OA\Schema(type="string", format="date", example="2024-02-15")
     *         ),
     *         @OA\Response(
     *             response=200,
     *             description="Успешный ответ",
     *             @OA\JsonContent(
     *                 type="object",
     *                 @OA\Property(property="status", type="string", example="success"),
     *                 @OA\Property(property="message", type="string", example="Список переводчиков готов"),
     *                 @OA\Property(
     *                     property="data",
     *                     type="object",
     *                     @OA\Property(property="available_count", type="integer", example=3)
     *                 )
     *             )
     *         ),
     *         @OA\Response(
     *             response=400,
     *             description="Неверные параметры запроса",
     *             @OA\JsonContent(
     *                 type="object",
     *                 @OA\Property(property="status", type="string", example="error"),
     *                 @OA\Property(property="message", type="string", example="Неверные параметры запроса")
     *             )
     *         ),
     *         @OA\Response(
     *             response=404,
     *             description="Язык не найден",
     *             @OA\JsonContent(
     *                 type="object",
     *                 @OA\Property(property="status", type="string", example="error"),
     *                 @OA\Property(property="message", type="string", example="Язык не найден")
     *             )
     *         )
     *     )
     * )
     */
    public function actionCheckAvailability($language_id = null, $date = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Использование сервиса из модуля
        $service = new TranslatorAvailabilityService();
        return $service->checkAvailability($language_id, $date);
    }
}
