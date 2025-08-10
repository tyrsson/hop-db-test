<?php

declare(strict_types=1);

use App\ConfigInterface;

/**
 * 'driver'   => Driver::class, // new config value
 * 'driver'   => 'Pdo_Mysql', // old config value
 */
return [
    'db' => [
        'driver'       => 'Mysqli',
        'username'     => 'jsmith',
        'password'     => 'jsmith',
        'hostname'    => 'localhost',
        'database'    => 'laminasdb_test',
        'port'        => '3306',
        'charset'  => 'utf8',
        //'driver'     => 'Mysqli',
        //'driver'     => Mysqli::class, // new config value
        'connection' => [ // new config value
            //'dsn'      => 'mysql:dbname=laminas_db_test;host=localhost;port=3306;charset=utf8',
            //'dsn'      => $dsn, // sqlite, dsn is the only supported parameter
            //'username' => 'jsmith', // user, username
            //'password' => 'jsmith', // pass, password
            //'hostname' => 'localhost', // host, hostname
            //'port'     => '3306',
            'charset'  => 'utf8',
            //'dbname'   => 'phpdb_test.db',
            //'dbname'   => 'laminasdb_test', // dbname, database, db
            'driver_options' => [], // driver_options
        ],
        // 'options'    => [ // new config value,
        //     'buffer_results' => false, // buffer_results, gets passed to Statement, default is false
        // ],
        //'profiler' => Profiler::class, // new config value
    ],
];
/**
 * sqlite supported parameters:
 * 'dsn' => 'sqlite:/path/to/database.db', // required
 * 'dsn' => 'sqlite::memory:', // in-memory database
 * 'dsn' => 'C:\path\to\database.db', // Windows path
 * 'dsn' => '/path/to/database.db', // Unix path
 * 'charset' => 'utf8', // optional
 * 'driver_options' => [], // optional, pdo driver specific options
 */