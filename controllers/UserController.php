<?php

namespace humhub\modules\darkMode\controllers;

use humhub\components\access\ControllerAccess;
use humhub\modules\darkMode\models\UserSetting;
use Yii;
use yii\web\BadRequestHttpException;

class UserController extends \humhub\components\Controller
{
    /**
     * Not strict, so guests can switch the mode on public pages even if guest mode is disabled
     */
    protected $access = ControllerAccess::class;

    protected function getAccessRules()
    {
        return [
            ['post' => ['switch']],
            ['json' => ['switch']],
        ];
    }

    /**
     * The former account settings page: the colour mode is now in the core account settings
     */
    public function actionIndex()
    {
        return $this->redirect(['/user/appearance']);
    }

    /**
     * Saves the mode selected in the top bar dropdown
     */
    public function actionSwitch()
    {
        $form = new UserSetting();
        $form->darkMode = Yii::$app->request->post('mode');

        if (!$form->save()) {
            throw new BadRequestHttpException('Invalid mode.');
        }

        return ['success' => true];
    }
}
