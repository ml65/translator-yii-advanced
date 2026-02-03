<?php

use common\models\Translator;
use frontend\assets\VueAsset;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\helpers\Json;
/** @var yii\web\View $this */
/** @var common\models\Translator[] $translators */

$this->title = 'Переводчики';
$this->params['breadcrumbs'][] = $this->title;

// Регистрируем Vue Asset
VueAsset::register($this);

// Подготавливаем данные для Vue
$translatorsData = [];
foreach ($translators as $translator) {
    $translatorsData[] = [
        'id' => $translator->id,
        'name' => $translator->name,
        'email' => $translator->email,
        'languages' => ArrayHelper::map($translator->languages, 'id', 'name'),
        'works_weekdays' => (bool)$translator->works_weekdays,
        'works_weekends' => (bool)$translator->works_weekends,
    ];
}

$getDetailsUrl = Url::to(['translator/get-details']);
$getBusyDatesUrl = Url::to(['translator/get-busy-dates']);

// Передаем данные в JavaScript
$this->registerJs("
    window.translatorsData = " . Json::encode($translatorsData) . ";
    window.getDetailsUrl = " . Json::encode($getDetailsUrl) . ";
    window.busyDatesUrl = " . Json::encode($getBusyDatesUrl) . ";
", \yii\web\View::POS_HEAD);
?>
<div class="translator-index">
    <div id="translator-app"></div>
</div>
