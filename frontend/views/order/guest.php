<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Заказ перевода';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-guest">
    <div class="alert alert-warning">
        <h4>Требуется авторизация</h4>
        <p>Для создания заказа на перевод необходимо авторизоваться в системе.</p>
        <p>
            <?= Html::a('Войти', ['site/login'], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Зарегистрироваться', ['site/signup'], ['class' => 'btn btn-success']) ?>
        </p>
    </div>
</div>

