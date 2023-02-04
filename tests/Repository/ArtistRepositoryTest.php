<?php

namespace App\Tests\Repository;

use App\DataFixtures\ArtistFixture;
use App\Entity\Artist;
use App\Repository\ArtistRepository;
use App\Tests\AbstractCustomTest;

class ArtistRepositoryTest extends AbstractCustomTest
{
    private static ArtistRepository|null $repository;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$repository = self::getContainer()->get(ArtistRepository::class);
        self::loadFixtures([ArtistFixture::class]);
    }

    public static function tearDownAfterClass(): void
    {
        self::truncateEntities([Artist::class]);
    }

    public function testGetAll()
    {
        $results = self::$repository->getAll();
        $this->assertIsArray($results);
        foreach ($results as $result) {
            $this->assertInstanceOf(Artist::class, $result);
        }
    }
}
