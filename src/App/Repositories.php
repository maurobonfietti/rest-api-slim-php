<?php

declare(strict_types=1);

use App\Repository\NoteRepository;
use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use Psr\Container\ContainerInterface;

return [
    'user_repository' => static fn (
        ContainerInterface $container
    ): UserRepository => new UserRepository($container->get('db')),

    'task_repository' => static fn (
        ContainerInterface $container
    ): TaskRepository => new TaskRepository($container->get('db')),

    'note_repository' => static fn (
        ContainerInterface $container
    ): NoteRepository => new NoteRepository($container->get('db')),
];
