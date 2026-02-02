<?php

namespace backend\controllers;

use common\models\TranslationOrder;
use common\models\TranslationOrderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TranslationOrderController implements the read-only actions for TranslationOrder model.
 */
class TranslationOrderController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        // Read-only controller, no POST actions needed
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all TranslationOrder models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TranslationOrderSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // Получаем занятые даты текущего месяца
        $firstDayOfMonth = date('Y-m-01');
        $lastDayOfMonth = date('Y-m-t');
        $busyDates = TranslationOrder::find()
            ->select('rental_date')
            ->distinct()
            ->where(['>=', 'rental_date', $firstDayOfMonth])
            ->andWhere(['<=', 'rental_date', $lastDayOfMonth])
            ->column();

        // Преобразуем в массив для удобной проверки
        $busyDatesArray = array_flip($busyDates);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'busyDates' => $busyDatesArray,
        ]);
    }

    /**
     * Displays a single TranslationOrder model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Finds the TranslationOrder model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return TranslationOrder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TranslationOrder::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

