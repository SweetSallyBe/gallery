<?php

namespace App\Controller;

use App\Repository\ArtistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ArtistsController extends AbstractController
{
    #[Route('/artists', name: 'app_artists')]
    public function index(ArtistRepository $artistRepository): Response
    {
        return $this->render('artists/index.html.twig', [
            'title'     => 'Onze kunstenaars | Sally\'s Creative Makers',
            'pageTitle' => 'Alle kunstenaars',
            'artists'   => $artistRepository->getAll(),
        ]);
    }

    #[Route('/artist/{artistId}/{fullName}', name: 'app_artist_single')]
    public function artist(ArtistRepository $artistRepository, int $artistId, string $fullName): Response
    {
        $artist = $artistRepository->find($artistId);
        if (!$artist) {
            throw new \Exception('Artist not found');
        }
        if ($artist->getFullName() != $fullName) {
            return $this->redirectToRoute(
                'app_artist_single',
                ['artistId' => $artist->getId(), 'fullName' => $artist->getFullName()],
                Response::HTTP_MOVED_PERMANENTLY
            );
        }
        return $this->render(
            'artists/artist.html.twig',
            ['title'     => $artist->getFullName() . ' | SweetsSally\'s Gallery',
             'pageTitle' => $artist->getFullName(),
             'artist'    => $artist]
        );
    }
}
