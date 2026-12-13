<?php

namespace App\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsMiddleware;
use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\AbstractSQLiteDriver\Middleware\EnableForeignKeys;
use Doctrine\DBAL\Driver\Middleware;

#[AsMiddleware]
final class EnableSqliteForeignKeys implements Middleware
{
    public function wrap(Driver $driver): Driver
    {
        return (new EnableForeignKeys())->wrap($driver);
    }
}
