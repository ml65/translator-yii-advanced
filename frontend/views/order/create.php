<?php

/** @var yii\web\View $this */
/** @var common\models\TranslationOrder $model */
/** @var common\models\Language[] $languages */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Url;

$this->title = 'Заказ перевода';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <?php $form = ActiveForm::begin(['id' => 'order-form']); ?>

            <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Введите тему перевода']) ?>

            <?= $form->field($model, 'rental_date')->input('date', [
                'class' => 'form-control',
                'id' => 'rental-date',
                'min' => date('Y-m-d'),
            ]) ?>

            <?= $form->field($model, 'language_id')->dropDownList(
                \yii\helpers\ArrayHelper::map($languages, 'id', 'name'),
                [
                    'prompt' => 'Выберите язык перевода',
                    'id' => 'language-select',
                    'class' => 'form-control',
                ]
            ) ?>

            <?= $form->field($model, 'translator_id')->dropDownList(
                [],
                [
                    'prompt' => 'Сначала выберите дату и язык',
                    'id' => 'translator-select',
                    'class' => 'form-control',
                    'disabled' => true,
                ]
            ) ?>

            <div class="form-group">
                <?= Html::submitButton('Создать заказ', ['class' => 'btn btn-success']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
$url = Url::to(['order/get-available-translators']);
$js = <<<JS
$(document).ready(function() {
    var \$dateInput = $('#rental-date');
    var \$languageSelect = $('#language-select');
    var \$translatorSelect = $('#translator-select');
    
    function updateTranslators() {
        var date = \$dateInput.val();
        var language_id = \$languageSelect.val();
        
        if (!date || !language_id) {
            \$translatorSelect.html('<option value="">Сначала выберите дату и язык</option>');
            \$translatorSelect.prop('disabled', true);
            return;
        }
        
        \$translatorSelect.prop('disabled', true);
        \$translatorSelect.html('<option value="">Загрузка...</option>');
        
        $.ajax({
            url: '$url',
            type: 'GET',
            data: {
                date: date,
                language_id: language_id
            },
            success: function(response) {
                var options = '<option value="">Выберите переводчика</option>';
                
                if (response.translators && response.translators.length > 0) {
                    $.each(response.translators, function(index, translator) {
                        options += '<option value="' + translator.id + '">' + translator.name + ' (' + translator.email + ')</option>';
                    });
                    \$translatorSelect.prop('disabled', false);
                } else {
                    options = '<option value="">Нет доступных переводчиков на выбранную дату</option>';
                }
                
                \$translatorSelect.html(options);
            },
            error: function() {
                \$translatorSelect.html('<option value="">Ошибка загрузки переводчиков</option>');
            }
        });
    }
    
    \$dateInput.on('change', updateTranslators);
    \$languageSelect.on('change', updateTranslators);
});
JS;
$this->registerJs($js);
?>

