<?php

namespace humhub\modules\darkMode\models;

use Yii;

/**
 * Module Configuration model
 */
class Config extends \yii\base\Model
{
    public $showButton = true;

    public function init()
    {
        parent::init();

        $module = Yii::$app->getModule('dark-mode');
        // make sure module is enabled before retrieving settings, see https://github.com/felixhahnweilheim/humhub-dark-mode/issues/48
        if ($module) {
            $this->showButton = $module->settings->get('showButton', $this->showButton);
        }
    }

    public function rules()
    {
        return [
            ['showButton', 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'showButton' => Yii::t('DarkModeModule.admin', 'Show Button in Top Bar'),
        ];
    }

    public function attributeHints()
    {
        return [
            'showButton' => Yii::t('DarkModeModule.admin', 'Users can also choose the colour mode in their account settings, under Appearance.'),
        ];
    }

    public function save()
    {
        if (!$this->validate()) {
            return false;
        }

        Yii::$app->getModule('dark-mode')->settings->set('showButton', $this->showButton);

        return true;
    }
}
