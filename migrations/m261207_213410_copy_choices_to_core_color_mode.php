<?php

use humhub\components\Migration;
use yii\db\Query;

/**
 * Since HumHub 1.20 the colour mode is a core setting: copies the default mode and the users' choices of the module to
 * it, then deletes the module's settings
 */
class m261207_213410_copy_choices_to_core_color_mode extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $userChoices = (new Query())
            ->select(['contentcontainer_id', 'value'])
            ->from('contentcontainer_setting')
            ->where(['module_id' => 'dark-mode', 'name' => 'darkMode'])
            ->all($this->db);
        $moduleDefault = (new Query())
            ->select('value')
            ->from('setting')
            ->where(['module_id' => 'dark-mode', 'name' => 'defaultMode'])
            ->scalar($this->db);

        // First enable of the module: nothing to copy
        if ($userChoices === [] && $moduleDefault === false) {
            return;
        }

        // The instance used the module's dark mode, so the core one is allowed
        $this->upsert('setting', ['module_id' => 'admin', 'name' => 'colorMode.allowDark', 'value' => '1'], false);

        $coreDefault = (new Query())
            ->select('value')
            ->from('setting')
            ->where(['module_id' => 'user', 'name' => 'colorMode'])
            ->scalar($this->db);
        if ($coreDefault === false) {
            // Light is the built-in default of the core and is not stored
            $coreDefault = $this->toCoreValue($moduleDefault);
            if ($coreDefault !== 'light') {
                $this->insert('setting', ['module_id' => 'user', 'name' => 'colorMode', 'value' => $coreDefault]);
            }
        }

        $chosenInCore = (new Query())
            ->select('contentcontainer_id')
            ->from('contentcontainer_setting')
            ->where(['module_id' => 'user', 'name' => 'colorMode'])
            ->column($this->db);

        foreach ($userChoices as $choice) {
            $value = $this->toCoreValue($choice['value']);
            // A choice made in the core wins; a choice equal to the default follows later changes of the default
            if ($value === $coreDefault || in_array($choice['contentcontainer_id'], $chosenInCore)) {
                continue;
            }
            $this->insert('contentcontainer_setting', [
                'module_id' => 'user',
                'contentcontainer_id' => $choice['contentcontainer_id'],
                'name' => 'colorMode',
                'value' => $value,
            ]);
        }

        $this->delete('contentcontainer_setting', ['module_id' => 'dark-mode', 'name' => 'darkMode']);
        $this->delete('setting', ['module_id' => 'dark-mode', 'name' => 'defaultMode']);

        Yii::$app->cache->flush();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261207_213410_copy_choices_to_core_color_mode cannot be reverted.\n";

        return false;
    }

    private function toCoreValue(string|false|null $value): string
    {
        return match ($value) {
            'light', 'dark' => $value,
            // "default" (follow system) was also the module's built-in default
            default => 'system',
        };
    }
}
