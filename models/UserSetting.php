<?php

namespace humhub\modules\darkMode\models;

use humhub\components\Appearance;
use Yii;

/**
 * The colour mode chosen in the top bar: the core setting for logged-in users, the session for guests
 */
class UserSetting extends \yii\base\Model
{
    const OPTION_DEFAULT = Appearance::SYSTEM;
    const OPTION_LIGHT = Appearance::LIGHT;
    const OPTION_DARK = Appearance::DARK;

    const SESSION_KEY = 'dark-mode.colorMode';

    public $darkMode;

    public function init()
    {
        parent::init();

        $this->darkMode = Yii::$app->user->isGuest
            ? (self::getGuestMode() ?? Yii::$app->appearance->getDefault(Appearance::COLOR_MODE))
            : Yii::$app->appearance->get(Appearance::COLOR_MODE);
    }

    /**
     * @return string|null the mode the guest chose, null if none
     */
    public static function getGuestMode(): ?string
    {
        if (!Yii::$app->session->getHasSessionId() && !Yii::$app->session->isActive) {
            return null;
        }

        $mode = Yii::$app->session->get(self::SESSION_KEY);

        return in_array($mode, [self::OPTION_DEFAULT, self::OPTION_LIGHT, self::OPTION_DARK], true) ? $mode : null;
    }

    public function rules()
    {
        return [
            ['darkMode', 'in', 'range' => [self::OPTION_DEFAULT, self::OPTION_LIGHT, self::OPTION_DARK]],
        ];
    }

    /**
     * Returns available options
     *
     * @return array the options
     */
    public function getOptions()
    {
        $labels = [
            static::OPTION_DEFAULT => Yii::t('DarkModeModule.base', 'Follow system'),
            static::OPTION_LIGHT => Yii::t('DarkModeModule.base', 'Light'),
            static::OPTION_DARK => Yii::t('DarkModeModule.base', 'Dark'),
        ];

        $default = Yii::$app->appearance->getDefault(Appearance::COLOR_MODE);
        $labels[$default] .= ' ' . Yii::t('DarkModeModule.base', '(Default)');

        return $labels;
    }

    public function save()
    {
        if (!Yii::$app->appearance->isDarkModeAllowed() || !$this->validate()) {
            return false;
        }

        if (Yii::$app->user->isGuest) {
            Yii::$app->session->set(self::SESSION_KEY, $this->darkMode);
        } else {
            Yii::$app->appearance->set(Appearance::COLOR_MODE, $this->darkMode, Yii::$app->user->getIdentity());
        }

        return true;
    }
}
