<?php

use humhub\helpers\Html;
use humhub\modules\ui\icon\widgets\Icon;

/* @var $url string */
/* @var $options array */
/* @var $current string */
/* @var $icons array */

$toggleLabel = Yii::t('DarkModeModule.base', 'Dark Mode');
?>
<div class="btn-group dark-mode">
    <?= Html::a(Icon::get('moon-o'), '#', [
        'role' => 'button',
        'data-bs-toggle' => 'dropdown',
        'aria-expanded' => 'false',
        'aria-label' => $toggleLabel,
        'title' => $toggleLabel,
    ]) ?>
    <ul class="dropdown-menu dropdown-menu-end">
        <?php foreach ($options as $mode => $label) : ?>
            <li>
                <?= Html::a(Icon::get($icons[$mode])->fixedWith() . ' ' . Html::encode($label), '#', [
                    'class' => ['dropdown-item', $mode === $current ? 'active' : ''],
                    'aria-current' => $mode === $current ? 'true' : null,
                    'data-action-click' => 'dark-mode.switch.switchMode',
                    'data-action-url' => $url,
                    'data-mode' => $mode,
                ]) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
