<?php

namespace App\Tests\Entity;

use App\DataFixtures\ArtistFixture;
use App\DataFixtures\WorkFixture;
use App\Entity\Artist;
use App\Entity\Photo;
use App\Entity\Work;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class WorkTest extends KernelTestCase
{
    private static ValidatorInterface|null $validator;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$validator = self::getContainer()->get('validator');
    }

    public function testCreation()
    {
        $work = WorkFixture::factory();
        dd(sprintf('%s: %s', __FILE__, __LINE__), $work->getRouteUrlProperty());
        $this->assertInstanceOf(Work::class, $work);
        $this->assertIsString($work->getTitle());
        $this->assertIsString($work->getDescription());
        $this->assertIsNumeric($work->getPrice());
        $this->assertInstanceOf(\DateTime::class, $work->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $work->getUpdatedAt());
        $this->assertIsString($work->getCreatedAtFormatted());
        $this->assertIsString($work->getUpdatedAtFormatted());
        foreach ($work->getPhotos() as $photo) {
            $this->assertInstanceOf(Photo::class, $photo);
            //$this->assertFileExists($photo->getImage());
        }
        $this->unlinkPhotos($work);
    }

    /**
     * @dataProvider dataProviderValidation
     */
    public function testValidation(string $property, $value, int $numberOfErrorsExpected)
    {
        $work = WorkFixture::factory();
        $errors = self::$validator->validate($work);
        $this->assertEquals(0, $errors->count());
        $work2 = WorkFixture::factory();
        $setMethod = 'set' . ucfirst($property);
        $getMethod = 'get' . ucfirst($property);
        $work2->$setMethod($value);
        $errors = self::$validator->validate($work2);
        $this->assertEquals($numberOfErrorsExpected, $errors->count());
        $work2->$setMethod($work->$getMethod());
        $this->unlinkPhotos($work);
        $this->unlinkPhotos($work2);
    }

    private function dataProviderValidation(): array
    {
        $realLongString
            = 'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA';
        return [
            ['title', '', 2],
            ['title', $realLongString, 1],
            ['price', '-3.9', 1],
            ['price', '0.9', 0],
        ];
    }

    private function unlinkPhotos(Work $work): void
    {
        foreach ($work->getPhotos() as $photo) {
            unlink($photo->getImage());
        }
    }
}
