<?php

/** @var yii\web\View $this */
/** @var common\models\TranslationOrder[] $orders */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Мои заказы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать новый заказ', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <p>У вас пока нет заказов на перевод.</p>
            <p><?= Html::a('Создать первый заказ', ['create'], ['class' => 'btn btn-primary']) ?></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Тема перевода</th>
                        <th>Язык</th>
                        <th>Переводчик</th>
                        <th>Дата перевода</th>
                        <th>Дата создания</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order->id ?></td>
                            <td><?= Html::encode($order->title) ?></td>
                            <td><?= $order->language ? Html::encode($order->language->name) : '<span class="text-muted">Не указан</span>' ?></td>
                            <td>
                                <?php if ($order->translator): ?>
                                    <?= Html::encode($order->translator->name) ?>
                                    <br>
                                    <small class="text-muted"><?= Html::encode($order->translator->email) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">Не указан</span>
                                <?php endif; ?>
                            </td>
                            <td><?= Yii::$app->formatter->asDate($order->rental_date, 'php:d.m.Y') ?></td>
                            <td><?= Yii::$app->formatter->asDatetime($order->created_at) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

