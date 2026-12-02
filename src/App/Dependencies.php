<?php

declare(strict_types=1);

use App\Service\RedisService;
use Psr\Container\ContainerInterface;

return [
    'db' => static function (ContainerInterface $container): PDO {
        $database = $container->get('settings')['db'];
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;port=%s;charset=utf8',
            $database['host'],
            $database['name'],
            $database['port']
        );
        $pdo = new PDO($dsn, $database['user'], $database['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        return $pdo;
    },

    'redis_service' => static function (ContainerInterface $container): RedisService {
        $redis = $container->get('settings')['redis'];

        return new RedisService(new \Predis\Client($redis['url']));
    },
];
