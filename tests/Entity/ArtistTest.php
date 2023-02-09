<?php

namespace App\Tests\Entity;

use App\DataFixtures\ArtistFixture;
use App\Entity\Artist;
use Faker\Factory;
use PHPUnit\Framework\TestCase;

class ArtistTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
    }

    public function testCreation()
    {
        $artist = ArtistFixture::factory();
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
    }
}
