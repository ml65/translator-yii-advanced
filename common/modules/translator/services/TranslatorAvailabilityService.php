<?php

namespace common\modules\translator\services;

use common\models\Language;
use common\models\TranslatorSearch;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

/**
 * Сервис для проверки доступности переводчиков
 */
class TranslatorAvailabilityService
{
    /**
     * Проверка доступности переводчиков
     * 
     * @param int $language_id ID языка
     * @param string $date Дата в формате YYYY-MM-DD
     * @return array Результат проверки
     * @throws BadRequestHttpException
     * @throws NotFoundHttpException
     */
    public function checkAvailability($language_id, $date)
    {
        // Валидация параметров
        if (empty($language_id)) {
            throw new BadRequestHttpException('Параметр language_id обязателен');
        }

        if (empty($date)) {
            throw new BadRequestHttpException('Параметр date обязателен');
        }

        // Валидация формата даты
        $dateTimestamp = strtotime($date);
        if ($dateTimestamp === false) {
            throw new BadRequestHttpException('Неверный формат даты. Используйте формат YYYY-MM-DD');
        }

        // Проверка формата даты YYYY-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            throw new BadRequestHttpException('Неверный формат даты. Используйте формат YYYY-MM-DD');
        }

        // Проверка существования языка
        $language = Language::findOne($language_id);
        if (!$language) {
            throw new NotFoundHttpException('Язык с ID ' . $language_id . ' не найден');
        }

        // Поиск доступных переводчиков
        $searchModel = new TranslatorSearch();
        $availableTranslators = $searchModel->findAvailableTranslators($date, $language_id)->all();

        $count = count($availableTranslators);

        // Формирование ответа
        if ($count > 0) {
            $message = 'Список переводчиков готов';
        } else {
            $message = 'Нет свободных переводчиков';
        }

        return [
            'status' => 'success',
            'message' => $message,
            'data' => [
                'available_count' => $count,
            ],
        ];
    }
}

