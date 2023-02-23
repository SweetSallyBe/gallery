<?php

namespace App\Tests\Entity;

use App\DataFixtures\PhotoFixture;
use App\Entity\Photo;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PhotoTest extends KernelTestCase
{
    private static ValidatorInterface|null $validator;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$validator = self::getContainer()->get('validator');
    }

    public function testCreation()
    {
        $photo = PhotoFixture::factory();
        $this->assertInstanceOf(Photo::class, $photo);
        $this->assertIsString($photo->getTitle());
        $this->assertIsString($photo->getDescription());
        $this->assertInstanceOf(\DateTime::class, $photo->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $photo->getUpdatedAt());
        $this->assertFileExists($photo->getImage());
        unlink($photo->getImage());
        $this->assertFileDoesNotExist($photo->getImage());

    }

    /**
     * @dataProvider dataProviderValidation
     */
    public function testValidation(string $property, $value, int $numberOfErrorsExpected)
    {
        $photo = PhotoFixture::factory();
        $errors = self::$validator->validate($photo);
        $this->assertEquals(0, $errors->count());
        $photo2 = PhotoFixture::factory();
        $file = $photo2->getImage();
        $setMethod = 'set' . ucfirst($property);
        $getMethod = 'get' . ucfirst($property);
        $photo2->$setMethod($value);
        $errors = self::$validator->validate($photo2);
        $this->assertEquals($numberOfErrorsExpected, $errors->count());
        $photo2->$setMethod($photo->$getMethod());
        unlink($photo->getImage());
        unlink($file);
    }

    private function dataProviderValidation(): array
    {
        $realLongString
            = 'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA';
        return [
            ['title', '', 2],
            ['title', $realLongString, 1],
            ['image', '', 2],
            ['image', $realLongString, 1],
        ];
    }
}
