<?php

namespace App\Tests\Entity;

use App\DataFixtures\ArtistFixture;
use App\Entity\Artist;
use App\Entity\Photo;
use App\Entity\Work;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ArtistTest extends KernelTestCase
{
    private static ValidatorInterface|null $validator;

    public static function setUpBeforeClass(): void
    {
        self::bootKernel();
        self::$validator = self::getContainer()->get('validator');
    }

    public function testCreation()
    {
        $artist = ArtistFixture::factory();
        $this->assertInstanceOf(Artist::class, $artist);
        $this->assertIsString($artist->getFirstName());
        $this->assertIsString($artist->getLastName());
        $this->assertIsString($artist->getDisplayName());
        $this->assertEquals(
            $artist->getDisplayName() . ' - ' . $artist->getLastName() . ', ' . $artist->getFirstName(),
            $artist->getFullName()
        );
        $this->assertIsString($artist->getAbout());
        $this->assertIsString($artist->getContactAddressStreet());
        $this->assertIsNumeric($artist->getContactAddressNumber());
        $this->assertIsNumeric($artist->getContactAddressZip());
        $this->assertIsString($artist->getContactAddressCity());
        $this->assertIsString($artist->getContactAddressCountry());
        $this->assertIsString($artist->getContactPhoneHome());
        $this->assertIsString($artist->getContactPhoneMobile());
        $this->assertIsString($artist->getMail());
        $this->assertIsIterable($artist->getWorks());
        $this->assertInstanceOf(\DateTime::class, $artist->getCreatedAt());
        $this->assertInstanceOf(\DateTime::class, $artist->getUpdatedAt());
        $this->assertIsString($artist->getCreatedAtFormatted());
        $this->assertIsString($artist->getUpdatedAtFormatted());
        foreach ($artist->getWorks() as $work) {
            $this->assertInstanceOf(Work::class, $work);
        }
        foreach ($artist->getPhotos() as $photo) {
            $this->assertInstanceOf(Photo::class, $photo);
        }
        $this->unlinkPhotos($artist);
    }

    /**
     * @dataProvider dataProviderValidation
     */
    public function testValidation(string $property, $value, int $numberOfErrorsExpected)
    {
        $artist = ArtistFixture::factory();
        $errors = self::$validator->validate($artist);
        $this->assertEquals(0, $errors->count());
        $artist2 = ArtistFixture::factory();
        $setMethod = 'set' . ucfirst($property);
        $getMethod = 'get' . ucfirst($property);
        $artist2->$setMethod($value);
        $errors = self::$validator->validate($artist2);
        $this->assertEquals($numberOfErrorsExpected, $errors->count());
        $artist2->$setMethod($artist->$getMethod());
        $this->unlinkPhotos($artist);
        $this->unlinkPhotos($artist2);
    }

    private function dataProviderValidation(): array
    {
        $realLongString
            = 'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA';
        return [
            ['firstName', '', 2],
            ['firstName', $realLongString, 1],
            ['lastName', '', 2],
            ['lastName', $realLongString, 1],
            ['displayName', $realLongString, 1],
            ['contactAddressCountry', 'Een Land', 2],
            ['contactAddressCountry', 'XL', 1],
            ['mail', '', 1],
            ['mail', $realLongString, 2],
            ['mail', 'testmailgmailcom', 1],
            ['mail', 'testmail@gmail.com', 0],
            ['mail', 'testmail@gmail.co m', 1],
        ];
    }

    private function unlinkPhotos(Artist $artist): void
    {
        foreach ($artist->getPhotos() as $photo) {
            unlink($photo->getImage());
        }
    }
}
