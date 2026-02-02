<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Language $model */

$this->title = 'Создать язык';
$this->params['breadcrumbs'][] = ['label' => 'Языки перевода', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="language-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>

