<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS;

use Illuminate\Contracts\Container\Container;
use RuntimeException;

class QueryBus
{
    public function __construct(
        private Container $container
    ) {}

    public function dispatch(object $query): mixed
    {
        $handlerClass = $this->getHandlerClass($query);

        if (!class_exists($handlerClass)) {
            throw new RuntimeException("Handler for query " . get_class($query) . " not found");
        }

        $handler = $this->container->make($handlerClass);

        return $handler->handle($query);
    }

    private function getHandlerClass(object $query): string
    {
        return get_class($query) . 'Handler';
    }
}
