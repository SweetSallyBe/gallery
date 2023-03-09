<?php

namespace App\Tests\Repository;

use App\DataFixtures\ArtistFixture;
use App\Entity\Artist;
use App\Entity\Photo;
use App\Entity\Work;
use App\Repository\WorkRepository;
use App\Tests\AbstractCustomTest;

class WorkRepositoryTest extends AbstractCustomTest
{
    private static WorkRepository|null $repository;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$repository = self::getContainer()->get(WorkRepository::class);
        self::loadFixtures([ArtistFixture::class]);
    }

    public static function tearDownAfterClass(): void
    {
        self::truncateEntities([Artist::class, Work::class, Photo::class]);
    }

    public function testFind()
    {
        $work = self::$repository->find(1);
        $this->assertInstanceOf(Work::class, $work);
    }

    public function testGetMostRecentWorks()
    {
        $works = self::$repository->getMostRecentWorks(4);
        $this->assertEquals(4, count($works));
        $latest = 999999999999;
        foreach ($works as $work) {
            $this->assertInstanceOf(Work::class, $work);
            $this->assertLessThanOrEqual($latest, $work->getCreatedAt()->getTimestamp());
            $latest = $work->getCreatedAt()->getTimestamp();
        }
    }
}
