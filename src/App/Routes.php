<?php

declare(strict_types=1);

use App\Controller\Note;
use App\Controller\Task;
use App\Controller\User;
use App\Middleware\Auth;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return static function (App $app): App {
    $app->get('/', 'App\Controller\DefaultController:getHelp');
    $app->get('/status', 'App\Controller\DefaultController:getStatus');
    $app->post('/login', \App\Controller\User\Login::class);

    $app->group('/api/v1', function (RouteCollectorProxy $group): void {
        $group->group('/tasks', function (RouteCollectorProxy $group): void {
            $group->get('', Task\GetAll::class);
            $group->post('', Task\Create::class);
            $group->get('/{id}', Task\GetOne::class);
            $group->put('/{id}', Task\Update::class);
            $group->delete('/{id}', Task\Delete::class);
        })->add(new Auth());

        $group->group('/users', function (RouteCollectorProxy $group): void {
            $group->get('', User\GetAll::class)->add(new Auth());
            $group->post('', User\Create::class);
            $group->get('/{id}', User\GetOne::class)->add(new Auth());
            $group->put('/{id}', User\Update::class)->add(new Auth());
            $group->delete('/{id}', User\Delete::class)->add(new Auth());
        });

        $group->group('/notes', function (RouteCollectorProxy $group): void {
            $group->get('', Note\GetAll::class);
            $group->post('', Note\Create::class);
            $group->get('/{id}', Note\GetOne::class);
            $group->put('/{id}', Note\Update::class);
            $group->delete('/{id}', Note\Delete::class);
        });
    });

    return $app;
};
