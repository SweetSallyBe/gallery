<?php

namespace App\Tests;

use Doctrine\DBAL\Platforms\SqlitePlatform;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

abstract class AbstractCustomTest extends KernelTestCase
{
    protected static function loadFixtures(array $fixtures)
    {
        $container = self::getContainer();
        $entityManager = $container->get('doctrine.orm.entity_manager');
        foreach ($fixtures as $fixture) {
            $realFixtures = $container->get($fixture);
            $realFixtures->load($entityManager);
        }
    }

    protected static function truncateEntities(array $entities)
    {
        $container = self::getContainer();
        $entityManager = $container->get('doctrine.orm.entity_manager');
        $connection = $entityManager->getConnection();
        $databasePlatform = $connection->getDatabasePlatform();
        $platform = $connection->getDriver()->getDatabasePlatform();
        if (! $platform instanceof SqlitePlatform){
            $connection->executeQuery('SET FOREIGN_KEY_CHECKS=0');
        }
        foreach ($entities as $entity) {
            $query = $databasePlatform->getTruncateTableSQL(
                $entityManager->getClassMetadata($entity)->getTableName()
            );
            $connection->executeQuery($query);
        }
        if (!$platform instanceof SqlitePlatform){
            $connection->executeQuery('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}