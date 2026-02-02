<?php

use common\models\Translator;
use common\models\Language;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var common\models\TranslatorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Translators';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="translator-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Translator', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            'email:email',
            [
                'attribute' => 'languageId',
                'label' => 'Языки',
                'value' => function ($model) {
                    $languages = $model->getLanguages()->all();
                    return implode(', ', \yii\helpers\ArrayHelper::map($languages, 'id', 'name'));
                },
                'filter' => \yii\helpers\ArrayHelper::map(Language::find()->orderBy('name')->all(), 'id', 'name'),
                'filterInputOptions' => ['prompt' => 'Все языки', 'class' => 'form-control'],
            ],
            [
                'attribute' => 'works_weekdays',
                'format' => 'boolean',
                'filter' => [1 => 'Да', 0 => 'Нет'],
            ],
            [
                'attribute' => 'works_weekends',
                'format' => 'boolean',
                'filter' => [1 => 'Да', 0 => 'Нет'],
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Translator $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
