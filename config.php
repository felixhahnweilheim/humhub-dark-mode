<?php

use humhub\modules\darkMode\Events;
use humhub\widgets\NotificationArea;
use humhub\components\View;

return [
    'id' => 'dark-mode',
    'class' => 'humhub\modules\darkMode\Module',
    'namespace' => 'humhub\modules\darkMode',
    'events' => [
        ['class' => View::class, 'event' => View::EVENT_END_BODY, 'callback' => [Events::class, 'onViewEndBody']],
        ['class' => NotificationArea::class, 'event' => NotificationArea::EVENT_INIT, 'callback' => [Events::class, 'onNotificationAddonInit']],
    ]
];
