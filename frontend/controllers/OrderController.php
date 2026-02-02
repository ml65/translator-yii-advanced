<?php

namespace frontend\controllers;

use common\models\TranslationOrder;
use common\models\Translator;
use common\models\TranslatorSearch;
use common\models\Language;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;

/**
 * OrderController handles translation order functionality
 */
class OrderController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'get-available-translators'],
                        'roles' => ['?', '@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Displays order form or login message
     *
     * @return string
     */
    public function actionCreate()
    {
        // Проверяем авторизацию
        if (Yii::$app->user->isGuest) {
            return $this->render('guest');
        }

        $model = new TranslationOrder();
        $model->user_id = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Заказ на перевод успешно создан!');
                return $this->redirect(['index']);
            }
        }

        // Получаем список языков из справочника
        $languages = Language::find()
            ->orderBy('name')
            ->all();

        return $this->render('create', [
            'model' => $model,
            'languages' => $languages,
        ]);
    }

    /**
     * Lists user's orders
     *
     * @return string
     */
    public function actionIndex()
    {
        $orders = TranslationOrder::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Returns available translators for a given date and language
     *
     * @param string $date Date in Y-m-d format
     * @param int $language_id Language ID
     * @return Response
     */
    public function actionGetAvailableTranslators($date = null, $language_id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (empty($date) || empty($language_id)) {
            return ['translators' => []];
        }

        $searchModel = new TranslatorSearch();
        $translators = $searchModel->getAvailableTranslatorsList($date, $language_id);

        return ['translators' => $translators];
    }
}

