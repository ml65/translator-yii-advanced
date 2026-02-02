<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Translator $model */
/** @var yii\widgets\ActiveForm $form */
/** @var common\models\Language[] $languages */
?>

<div class="translator-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'languageIds')->checkboxList(
        \yii\helpers\ArrayHelper::map($languages, 'id', 'name'),
        [
            'item' => function($index, $label, $name, $checked, $value) {
                return '<div class="checkbox">' .
                    \yii\helpers\Html::checkbox($name, $checked, ['value' => $value, 'label' => $label]) .
                    '</div>';
            }
        ]
    )->label('Языки') ?>

    <?= $form->field($model, 'works_weekdays')->checkbox() ?>

    <?= $form->field($model, 'works_weekends')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
