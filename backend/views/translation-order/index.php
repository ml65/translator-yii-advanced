<?php

use common\models\TranslationOrder;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var common\models\TranslationOrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $busyDates Массив занятых дат (ключи - даты в формате Y-m-d) */

$this->title = 'Заказы на перевод';
$this->params['breadcrumbs'][] = $this->title;

// Данные для календаря
$currentDate = date('Y-m-d');
$firstDayOfMonth = date('Y-m-01');
$lastDayOfMonth = date('Y-m-t');
$firstDayWeekday = date('N', strtotime($firstDayOfMonth)); // 1=понедельник, 7=воскресенье
$daysInMonth = date('t');
$monthName = Yii::$app->formatter->asDate($firstDayOfMonth, 'LLLL yyyy');
?>
<div class="translation-order-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <?php Pjax::begin(); ?>
            <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

            <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'userName',
                'label' => 'Пользователь',
                'value' => function ($model) {
                    return $model->user ? Html::encode($model->user->username) : '';
                },
            ],
            [
                'attribute' => 'translatorName',
                'label' => 'Переводчик',
                'value' => function ($model) {
                    return $model->translator ? Html::encode($model->translator->name) : '';
                },
            ],
            [
                'attribute' => 'languageName',
                'label' => 'Язык',
                'value' => function ($model) {
                    return $model->language ? Html::encode($model->language->name) : '';
                },
            ],
            'title',
            [
                'attribute' => 'rental_date',
                'format' => 'date',
            ],
            [
                'attribute' => 'created_at',
                'format' => 'datetime',
                'filter' => false,
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{view}',
                'urlCreator' => function ($action, TranslationOrder $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

            <?php Pjax::end(); ?>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= Html::encode($monthName) ?></h3>
                </div>
                <div class="card-body">
                    <table class="calendar-table">
                        <thead>
                            <tr>
                                <th>Пн</th>
                                <th>Вт</th>
                                <th>Ср</th>
                                <th>Чт</th>
                                <th>Пт</th>
                                <th>Сб</th>
                                <th>Вс</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $day = 1;
                            $currentWeek = 0;
                            $maxWeeks = ceil(($daysInMonth + $firstDayWeekday - 1) / 7);
                            
                            for ($week = 0; $week < $maxWeeks; $week++): ?>
                                <tr>
                                    <?php for ($weekday = 1; $weekday <= 7; $weekday++): ?>
                                        <?php
                                        if (($week == 0 && $weekday < $firstDayWeekday) || $day > $daysInMonth):
                                            // Пустая ячейка
                                        ?>
                                            <td class="calendar-day empty"></td>
                                        <?php else:
                                            $dateStr = date('Y-m-', strtotime($firstDayOfMonth)) . str_pad($day, 2, '0', STR_PAD_LEFT);
                                            $isBusy = isset($busyDates[$dateStr]);
                                            $isToday = ($dateStr == $currentDate);
                                            $classes = ['calendar-day'];
                                            if ($isBusy) {
                                                $classes[] = 'has-orders';
                                            }
                                            if ($isToday) {
                                                $classes[] = 'today';
                                            }
                                        ?>
                                            <td class="<?= implode(' ', $classes) ?>" title="<?= $isBusy ? 'Есть заказы' : '' ?>">
                                                <?= $day ?>
                                            </td>
                                        <?php
                                            $day++;
                                        endif; ?>
                                    <?php endfor; ?>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <div class="calendar-legend mt-3">
                        <div class="legend-item">
                            <span class="legend-color has-orders"></span>
                            <span>Дни с заказами</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color today"></span>
                            <span>Сегодня</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.calendar-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
}

.calendar-table thead th {
    text-align: center;
    padding: 8px;
    font-weight: bold;
    border-bottom: 2px solid #dee2e6;
    color: #495057;
    font-size: 0.875rem;
}

.calendar-table tbody td {
    text-align: center;
    padding: 10px 5px;
    border: 1px solid #dee2e6;
    vertical-align: middle;
    min-width: 40px;
    height: 40px;
}

.calendar-day.empty {
    background-color: #f8f9fa;
    border: none;
}

.calendar-day.has-orders {
    background-color: #28a745 !important;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.calendar-day.has-orders:hover {
    background-color: #218838 !important;
}

.calendar-day.today {
    border: 2px solid #007bff !important;
    font-weight: bold;
}

.calendar-day.today.has-orders {
    border: 2px solid #0056b3 !important;
}

.calendar-legend {
    font-size: 0.875rem;
}

.legend-item {
    display: flex;
    align-items: center;
    margin-bottom: 5px;
}

.legend-color {
    display: inline-block;
    width: 20px;
    height: 20px;
    margin-right: 8px;
    border: 1px solid #dee2e6;
    border-radius: 3px;
}

.legend-color.has-orders {
    background-color: #28a745;
}

.legend-color.today {
    background-color: transparent;
    border: 2px solid #007bff;
}
</style>

