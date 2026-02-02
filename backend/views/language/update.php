<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Language $model */

$this->title = 'Обновить язык: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Языки перевода', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Обновить';
?>
<div class="language-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

