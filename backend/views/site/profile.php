<?php

/** @var yii\web\View $this */
/** @var common\models\User $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Профиль пользователя';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-profile">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'username',
                    'email:email',
                    [
                        'attribute' => 'status',
                        'value' => function ($model) {
                            return $model->status === \common\models\User::STATUS_ACTIVE 
                                ? '<span class="badge badge-success">Активен</span>' 
                                : '<span class="badge badge-danger">Неактивен</span>';
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'created_at',
                        'value' => function ($model) {
                            return Yii::$app->formatter->asDatetime($model->created_at);
                        },
                    ],
                    [
                        'attribute' => 'updated_at',
                        'value' => function ($model) {
                            return Yii::$app->formatter->asDatetime($model->updated_at);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>

