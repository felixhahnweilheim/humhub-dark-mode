<?php

namespace humhub\modules\darkMode;

use humhub\modules\darkMode\models\UserSetting;
use humhub\modules\darkMode\widgets\SwitchButton;
use humhub\components\View;
use Yii;
use yii\helpers\Json;

class Events
{
    /**
     * Applies the colour mode a guest chose in the top bar. Logged-in users need nothing here: their choice is the
     * core setting, which the core head script applies.
     */
    public static function onViewEndBody($event)
    {
        if (
            !Yii::$app->request instanceof \yii\web\Request
            || Yii::$app->request->isAjax
            || !Yii::$app->user->isGuest
            || !Yii::$app->appearance->isDarkModeAllowed()
        ) {
            return;
        }

        $mode = UserSetting::getGuestMode();
        if ($mode === null) {
            return;
        }

        // Registered after the core head script (View::endBody()), so it runs after it and its listener runs last
        $event->sender->registerJs('
            (function (mode) {
                var root = document.documentElement;
                var dark = window.matchMedia("(prefers-color-scheme: dark)");
                var apply = function () {
                    root.setAttribute("data-bs-theme", mode === "system" ? (dark.matches ? "dark" : "light") : mode);
                };
                apply();
                dark.addEventListener("change", apply);
            })(' . Json::htmlEncode($mode) . ');
        ', View::POS_HEAD, 'dark-mode-guest');
    }

    public static function onNotificationAddonInit($event)
    {
        if (
            Yii::$app->appearance->isDarkModeAllowed()
            && Yii::$app->getModule('dark-mode')->settings->get('showButton', true)
        ) {
            try {
                $event->sender->addWidget(SwitchButton::class, [], ['sortOrder' => 200]);
            } catch (\Throwable $e) {
                Yii::error($e, 'dark-mode');
            }
        }
    }
}
