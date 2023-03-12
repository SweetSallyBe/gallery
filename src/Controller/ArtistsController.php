<?php

namespace App\Controller;

use App\Repository\ArtistRepository;
use App\Repository\WorkRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ArtistsController extends AbstractController
{
    public const ROUTE_APP_ARTIST_SINGLE = 'app_artist_single';

    #[Route('/artists', name: 'app_artists')]
    public function index(ArtistRepository $artistRepository): Response
    {
        return $this->render('artists/index.html.twig', [
            'title'     => 'Onze kunstenaars | Sally\'s Creative Makers',
            'pageTitle' => 'Alle kunstenaars',
            'artists'   => $artistRepository->getAll(),
        ]);
    }

    #[Route('/artist/{artistId}/{fullName}', name: self::ROUTE_APP_ARTIST_SINGLE)]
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

    #[Route('/works', name: 'app_works')]
    public function allWorks(WorkRepository $workRepository)
    {
        return $this->render(
            'artists/works.html.twig',
            [
                'title'     => 'Alle werken | SweetsSally\'s Gallery',
                'pageTitle' => 'Alle werken',
                'works'     => $workRepository->getMostRecentWorks(1000)
            ]
        );
    }

    #[Route('/artist/{artistId}/{artistName}/{workId}/{workName}', name: 'app_artist_work')]
    public function work(ArtistRepository $artistRepository, WorkRepository $workRepository, int $artistId, string $artistName,
        int $workId, string $workName
    ) {
        $redirect = false;
        $artist = $artistRepository->find($artistId);
        $work = $workRepository->find($workId);
        if (!$artist) {
            throw new \Exception('Artist not found');
        }
        if (!$work) {
            throw new \Exception('Work not found');
        }

        if ($artist->getFullName() != $artistName) {
            $redirect = true;
        }
        if ($work->getTitle() != $workName) {
            $redirect = true;
        }

        if ($redirect) {
            return $this->redirectToRoute(
                'app_artist_work',
                ['artistId'   => $artist->getId(),
                 'artistName' => $artist->getFullName(),
                 'workId'     => $work->getId(),
                 'workName'   => $work->getTitle()],
                Response::HTTP_MOVED_PERMANENTLY
            );
        }

        return $this->render(
            'artists/work.html.twig',
            ['title'     => implode(' | ', [$artist->getFullName(), $work->getTitle(), 'SweetsSally\'s Gallery']),
             'pageTitle' => $artist->getFullName() . ' | ' . $work->getTitle(),
             'artist'    => $artist,
             'work'      => $work,
            ]
        );
    }
}
