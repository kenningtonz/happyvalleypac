<?php
return [
    'events' => [
        'path' => '/events',
        'controller' => 'Grav\Plugin\Events\Admin\EventsController',
        'action' => 'index'
    ],
    'events.add' => [
        'path' => '/events/add',
        'controller' => 'Grav\Plugin\Events\Admin\EventsController',
        'action' => 'add'
    ],
    'events.edit' => [
        'path' => '/events/edit',
        'controller' => 'Grav\Plugin\Events\Admin\EventsController',
        'action' => 'edit'
    ],
    'events.delete' => [
        'path' => '/events/delete',
        'controller' => 'Grav\Plugin\Events\Admin\EventsController',
        'action' => 'delete'
    ]
]; 