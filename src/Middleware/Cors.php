<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Wide-open CORS, with the same behaviour the old palanik/corsslim middleware had:
 * preflight (OPTIONS) requests are answered here, without reaching the router.
 */
final readonly class Cors implements MiddlewareInterface
{
    private const string ALLOW_ORIGIN = '*';

    private const string ALLOW_METHODS = 'GET,HEAD,PUT,POST,DELETE';

    public function __construct(private ResponseFactoryInterface $responseFactory)
    {
    }

    #[\Override]
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        if ($request->getMethod() !== 'OPTIONS') {
            return $handler->handle($request)
                ->withHeader('Access-Control-Allow-Origin', self::ALLOW_ORIGIN);
        }

        $response = $this->responseFactory->createResponse()
            ->withHeader('Access-Control-Allow-Origin', self::ALLOW_ORIGIN)
            ->withHeader('Access-Control-Allow-Methods', self::ALLOW_METHODS);
        $requestHeaders = $request->getHeaderLine('Access-Control-Request-Headers');
        if ($requestHeaders !== '') {
            $response = $response->withHeader('Access-Control-Allow-Headers', $requestHeaders);
        }

        return $response;
    }
}
