<?php

namespace App\Tests\Repository;

use App\DataFixtures\ArtistFixture;
use App\Entity\Artist;
use App\Entity\Photo;
use App\Entity\Work;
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
        self::truncateEntities([Artist::class, Work::class, Photo::class]);
    }

    public function testGetAll()
    {
        $results = self::$repository->getAll();
        $this->assertIsArray($results);
        foreach ($results as $result) {
            $this->assertInstanceOf(Artist::class, $result);
        }
    }

    public function testGetFront()
    {
        $results = self::$repository->getFront();
        //$this->assertLessThanOrEqual(4, count($results));
        foreach ($results as $result) {
            $this->assertInstanceOf(Artist::class, $result);
        }
    }

    public function testSave()
    {
        $artist = ArtistFixture::factory();
        self::$repository->save($artist);
        $this->assertGreaterThan(0, $artist->getId());
        $this->assertIsString($artist->getFirstName());
        $this->assertIsString($artist->getLastName());
        foreach ($artist->getPhotos() as $photo) {
            $this->assertInstanceOf(Photo::class, $photo);
            $this->assertGreaterThan(0, $photo->getId());
            //$this->assertFileExists($photo->getImage());
        }
        foreach ($artist->getWorks() as $work) {
            $this->assertInstanceOf(Work::class, $work);
            $this->assertGreaterThan(0, $work->getId());
            foreach ($work->getPhotos() as $photo) {
                $this->assertInstanceOf(Photo::class, $photo);
                $this->assertGreaterThan(0, $photo->getId());
                //$this->assertFileExists($photo->getImage());
            }
        }
    }

    public function testFind()
    {
        $artist = self::$repository->find(1);
        $this->assertInstanceOf(Artist::class, $artist);
    }

    public function testUpdate()
    {
        $artist = self::$repository->find(1);
        $artist->setMail('jantje@hotmail.com');
        $getDate = $artist->getUpdatedAt();
        self::$repository->save($artist);
        $getDateAfter = $artist->getUpdatedAt();
        $this->assertGreaterThanOrEqual($getDate, $getDateAfter);
    }

    public function testGetMostPopular()
    {
        $artists = self::$repository->getMostPopular(4);
        $this->assertEquals(4, count($artists));
        foreach ($artists as $artist) {
            $this->assertInstanceOf(Artist::class, $artist);
        }
    }
}
