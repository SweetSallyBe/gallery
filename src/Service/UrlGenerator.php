<?php

namespace App\Service;

use App\Repository\ArtistRepository;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class UrlGenerator
{
    private UrlGeneratorInterface $urlGenerator;
    private ArtistRepository $artistRepository;

    public function __construct(UrlGeneratorInterface $urlGenerator, ArtistRepository $artistRepository)
    {
        $this->urlGenerator = $urlGenerator;
        $this->artistRepository = $artistRepository;
    }

    public function generateUrl(string $routeName, array $params): string
    {
        switch ($routeName) {
            case 'app_artist_single';
                $artist = $this->artistRepository->find(end($params));
                return $this->urlGenerator->generate(
                    $routeName,
                    ['artistId' => $artist->getId(), 'fullName' => $artist->getFullName()]
                );
                dd(sprintf('%s: %s', __FILE__, __LINE__), $artist);
        }
        dd(sprintf('%s: %s', __FILE__, __LINE__), $routeName, $params);
    }
}
