<?php

declare(strict_types=1);

use Laminas\Db\Adapter\Adapter;
use Laminas\Db\Adapter\AdapterInterface;

// Delegate static file requests back to the PHP built-in webserver
if (PHP_SAPI === 'cli-server' && $_SERVER['SCRIPT_FILENAME'] !== __FILE__) {
    return false;
}

chdir(dirname(__DIR__));
require 'vendor/autoload.php';

/**
 * Self-called anonymous function that creates its own scope and keeps the global namespace clean.
 */
(function () {

    /** @var \Psr\Container\ContainerInterface $container */
    $container = require 'config/container.php';

    /** @var Adapter $dbAdapter */
    $dbAdapter = $container->get(AdapterInterface::class);
    $result = $dbAdapter->query('SELECT * FROM test', Adapter::QUERY_MODE_EXECUTE);
    var_dump($result);
})();
