<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\TranslationOrder $model */

$this->title = 'Заказ #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заказы на перевод', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="translation-order-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-default']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => function ($model) {
                    if ($model->user) {
                        return Html::encode($model->user->username) . ' (' . Html::encode($model->user->email) . ')';
                    }
                    return 'Не указан';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'translator_id',
                'label' => 'Переводчик',
                'value' => function ($model) {
                    if ($model->translator) {
                        return Html::encode($model->translator->name) . ' (' . Html::encode($model->translator->email) . ')';
                    }
                    return 'Не указан';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'language_id',
                'label' => 'Язык перевода',
                'value' => function ($model) {
                    return $model->language ? Html::encode($model->language->name) : 'Не указан';
                },
                'format' => 'raw',
            ],
            'title',
            [
                'attribute' => 'rental_date',
                'format' => 'date',
            ],
            [
                'attribute' => 'created_at',
                'format' => 'datetime',
            ],
            [
                'attribute' => 'updated_at',
                'format' => 'datetime',
            ],
        ],
    ]) ?>

</div>

