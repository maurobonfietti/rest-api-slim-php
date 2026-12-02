<?php

declare(strict_types=1);

namespace Tests\integration;

use Psr\Http\Message\ResponseInterface;
use Slim\App;
use Slim\Http\Factory\DecoratedServerRequestFactory;
use Slim\Psr7\Factory\ServerRequestFactory;

class BaseTestCase extends \PHPUnit\Framework\TestCase
{
    public static string $jwt = '';

    public function runApp(
        string $requestMethod,
        string $requestUri,
        ?array $requestData = null
    ): ResponseInterface {
        // Decorated so controllers get Slim\Http\ServerRequest, as in production.
        $request = new DecoratedServerRequestFactory(new ServerRequestFactory())
            ->createServerRequest($requestMethod, $requestUri)
            ->withHeader('Authorization', self::$jwt);

        parse_str($request->getUri()->getQuery(), $queryParams);
        $request = $request->withQueryParams($queryParams);

        if (isset($requestData)) {
            $request = $request->withParsedBody($requestData);
        }

        return $this->createApp()->handle($request);
    }

    /**
     * @return App<\Psr\Container\ContainerInterface|null>
     */
    private function createApp(): App
    {
        /** @var callable(): App<\Psr\Container\ContainerInterface|null> $createApp */
        $createApp = require __DIR__ . '/../../src/App/App.php';

        return $createApp();
    }
}
