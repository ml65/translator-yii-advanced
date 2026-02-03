<?php

namespace frontend\controllers;

use common\models\Translator;
use common\models\TranslationOrder;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;

/**
 * TranslatorController implements the read-only actions for Translator model.
 */
class TranslatorController extends Controller
{
    /**
     * Lists all Translator models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $translators = Translator::find()
            ->with('languages')  // Eager loading для оптимизации
            ->orderBy('name ASC')
            ->all();

        return $this->render('index', [
            'translators' => $translators,
        ]);
    }

    /**
     * Returns busy dates for a translator in a specific month
     *
     * @param int $id Translator ID
     * @param int $year Year
     * @param int $month Month (1-12)
     * @return Response
     */
    public function actionGetBusyDates($id, $year = null, $month = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (empty($year)) {
            $year = date('Y');
        }
        if (empty($month)) {
            $month = date('n');
        }

        // Валидация месяца и года
        if ($month < 1 || $month > 12) {
            return ['dates' => []];
        }

        $firstDayOfMonth = sprintf('%04d-%02d-01', $year, $month);
        $lastDayOfMonth = date('Y-m-t', strtotime($firstDayOfMonth));

        $busyDates = TranslationOrder::find()
            ->select('rental_date')
            ->distinct()
            ->where(['translator_id' => $id])
            ->andWhere(['>=', 'rental_date', $firstDayOfMonth])
            ->andWhere(['<=', 'rental_date', $lastDayOfMonth])
            ->column();

        return ['dates' => $busyDates];
    }

    /**
     * Returns translator details for modal window
     *
     * @param int $id Translator ID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionGetDetails($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $translator = Translator::find()
            ->with('languages')
            ->where(['id' => $id])
            ->one();

        if (!$translator) {
            throw new NotFoundHttpException('Переводчик не найден.');
        }

        $languages = \yii\helpers\ArrayHelper::map($translator->languages, 'id', 'name');

        return [
            'id' => $translator->id,
            'name' => $translator->name,
            'email' => $translator->email,
            'languages' => $languages,
            'works_weekdays' => $translator->works_weekdays,
            'works_weekends' => $translator->works_weekends,
        ];
    }
}
