<?php

namespace App\Tests\Service;

use App\DataFixtures\ArtistFixture;
use App\Service\UrlGenerator;
use App\Tests\AbstractCustomTest;

class UrlGeneratorTest extends AbstractCustomTest
{
    private UrlGenerator $urlGenerator;

    public function setUp(): void
    {
        self::bootKernel();
        $this->urlGenerator = self::getContainer()->get(UrlGenerator::class);
        //self::loadFixtures([ArtistFixture::class]);
    }

    public function tearDown(): void
    {
        //self::truncateEntities(['Artist']);
    }

    public function testConstruct()
    {
        $this->assertInstanceOf(UrlGenerator::class, $this->urlGenerator);
    }

    public function testGenerateUrl()
    {
        $url = 'app_artist_single';
        $params = ['', 'api', 'artists', 1];
        $generatedUrl = $this->urlGenerator->generateUrl($url, $params);
        $this->assertIsString($generatedUrl);
        $this->assertEquals('/artist/1/SweetSally%20-%20Brouckaert,%20Tim', $generatedUrl);
    }
}
