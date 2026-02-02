<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Translator $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Translators', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="translator-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'email:email',
            [
                'label' => 'Языки',
                'value' => function ($model) {
                    $languages = $model->getLanguages()->all();
                    if (empty($languages)) {
                        return 'Не указаны';
                    }
                    return implode(', ', \yii\helpers\ArrayHelper::map($languages, 'id', 'name'));
                },
            ],
            [
                'attribute' => 'works_weekdays',
                'value' => $model->works_weekdays ? 'Да' : 'Нет',
            ],
            [
                'attribute' => 'works_weekends',
                'value' => $model->works_weekends ? 'Да' : 'Нет',
            ],
        ],
    ]) ?>

</div>
