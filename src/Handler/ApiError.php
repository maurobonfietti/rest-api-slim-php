<?php

declare(strict_types=1);

namespace App\Handler;

use App\Exception\NotFound;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Exception\HttpNotFoundException;

final readonly class ApiError
{
    public function __construct(private ResponseFactoryInterface $responseFactory)
    {
    }

    public function __invoke(
        ServerRequestInterface $request,
        \Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails
    ): ResponseInterface {
        if ($exception instanceof HttpNotFoundException) {
            $exception = new NotFound('Route Not Found.', 404);
        }
        // PHP errors (TypeError, etc.) are handled as Slim 3's phpErrorHandler did:
        // logged, and their details hidden unless displayErrorDetails is on.
        if (! $exception instanceof \Exception && ! $displayErrorDetails) {
            if ($logErrors) {
                error_log((string) $exception);
            }

            return $this->render(500, [
                'message' => 'Slim Application Error',
                'status' => 'error',
                'code' => 500,
            ]);
        }
        $statusCode = $this->getStatusCode($exception);
        $response = $this->render($statusCode, [
            'message' => $exception->getMessage(),
            'class' => $exception::class,
            'status' => 'error',
            'code' => $statusCode,
        ]);
        if ($exception instanceof HttpMethodNotAllowedException) {
            $response = $response->withHeader(
                'Allow',
                implode(', ', $exception->getAllowedMethods())
            );
        }

        return $response;
    }

    /**
     * @param array<string, int|string> $data
     */
    private function render(int $statusCode, array $data): ResponseInterface
    {
        $body = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        $response = $this->responseFactory->createResponse($statusCode);
        $response->getBody()->write((string) $body);

        return $response->withHeader('Content-type', 'application/problem+json');
    }

    private function getStatusCode(\Throwable $exception): int
    {
        $statusCode = 500;
        if (is_int($exception->getCode()) &&
            $exception->getCode() >= 400 &&
            $exception->getCode() <= 599
        ) {
            $statusCode = $exception->getCode();
        }

        return $statusCode;
    }
}
