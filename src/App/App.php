<?php

declare(strict_types=1);

use App\Handler\ApiError;
use App\Middleware\Cors;
use DI\ContainerBuilder;
use Slim\App;
use Slim\Factory\AppFactory;

require_once __DIR__ . '/../../vendor/autoload.php';

/**
 * Builds the Slim application. Shared by public/index.php and the test suite.
 */
return static function (): App {
    $baseDir = __DIR__ . '/../../';
    $dotenv = Dotenv\Dotenv::createImmutable($baseDir);
    if (file_exists($baseDir . '.env')) {
        $dotenv->load();
    }
    $dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_PORT']);

    $containerBuilder = new ContainerBuilder();
    $containerBuilder->addDefinitions(
        require __DIR__ . '/Settings.php',
        require __DIR__ . '/Dependencies.php',
        require __DIR__ . '/Services.php',
        require __DIR__ . '/Repositories.php'
    );
    $container = $containerBuilder->build();

    AppFactory::setContainer($container);
    $app = AppFactory::create();

    // Middleware runs last-added-first: errors wrap CORS, which wraps routing.
    $app->addBodyParsingMiddleware();
    $app->addRoutingMiddleware();
    $app->add(new Cors($app->getResponseFactory()));
    $displayErrorDetails = (bool) $container->get('settings')['displayErrorDetails'];
    $errorMiddleware = $app->addErrorMiddleware($displayErrorDetails, true, true);
    $errorMiddleware->setDefaultErrorHandler(
        new ApiError($app->getResponseFactory())
    );

    (require __DIR__ . '/Routes.php')($app);

    return $app;
};
