<?php

use humhub\helpers\Html;
use humhub\widgets\bootstrap\Alert;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\form\ActiveForm;
use yii\helpers\Url;

?>

<div class="panel panel-default">
    <div class="panel-heading">
        <?= Yii::t('DarkModeModule.admin', '<strong>Dark Mode</strong> module configuration') ?>
    </div>
    <div class="panel-body">
        <?= Alert::info(Yii::t('DarkModeModule.admin', 'Whether the dark mode is allowed and the default colour mode are set in {link}.', [
            'link' => Html::a(
                Yii::t('DarkModeModule.admin', 'Administration › Appearance › Dark Mode'),
                Url::to(['/admin/appearance/dark-mode']),
            ),
        ]))->closeButton(false) ?>

        <?php if (!Yii::$app->appearance->isDarkModeAllowed()) : ?>
            <?= Alert::warning(Yii::t('DarkModeModule.admin', 'The dark mode is not allowed: the button is not shown in the top bar.'))->closeButton(false) ?>
        <?php endif; ?>

        <?php $form = ActiveForm::begin(['id' => 'configure-form']);?>

            <?= $form->field($model, 'showButton')->checkbox(); ?>

        <div class="mb-3">
            <?= Button::primary()->save()->submit() ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
