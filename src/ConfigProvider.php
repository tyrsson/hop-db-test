<?php

declare(strict_types=1);

namespace App;

use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Adapter\AdapterAbstractServiceFactory;
use Laminas\Db\Adapter\AdapterServiceFactory;

final class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'dependencies' => $this->getDependencies(),
        ];
    }

    private function getDependencies(): array
    {
        return [
            'abstract_factories' => [
                AdapterAbstractServiceFactory::class,
            ],
            'factories' => [
                AdapterInterface::class => AdapterServiceFactory::class,
            ],
        ];
    }
}
