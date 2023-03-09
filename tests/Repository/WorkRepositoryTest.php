<?php

namespace App\Tests\Repository;

use App\DataFixtures\ArtistFixture;
use App\DataFixtures\WorkFixture;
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
        //$dir = realpath(__DIR__ . '/../../public/uploads/works-test');
        //$files = glob($dir);
        //foreach ($files as $file) {
        //    if (is_file($file)) {
        //        unlink($file);
        //    }
        //}
    }

    public function testFind()
    {
        $work = self::$repository->find(1);
        $this->assertInstanceOf(Work::class, $work);
    }
}
