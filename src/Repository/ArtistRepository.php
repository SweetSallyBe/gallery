<?php

namespace App\Repository;

use App\Entity\Artist;
use Doctrine\Persistence\ManagerRegistry;
use SweetSallyBe\Helpers\Repository\AbstractRepository;

/**
 * @extends AbstractRepository<Artist>
 *
 * @method Artist|null find($id, $lockMode = null, $lockVersion = null)
 * @method Artist|null findOneBy(array $criteria, array $orderBy = null)
 * @method Artist[]    findAll()
 * @method Artist[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ArtistRepository extends AbstractRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Artist::class);
    }

    /**
     * @return Artist[]
     */
    public function getAll(): array
    {
        return $this->createQueryBuilder('a')
            ->select()
            ->orderBy('a.lastName')
            ->addOrderBy('a.firstName')
            ->getQuery()->getResult();
    }

    public function getFront(): array
    {
        return $this->getFrontQuery()
            ->getQuery()
            ->getResult();
    }

    public function getFrontQuery(string $alias = 'a'): \Doctrine\ORM\QueryBuilder
    {
        return $this->createQueryBuilder($alias)
            ->select()
            ->orderBy(sprintf('%s.createdAt', $alias), 'DESC');
    }

    /**
     * @return Artist[]
     */
    public function getMostPopular(int $number = 3): array
    {
        return $this->createQueryBuilder('a')
            ->setMaxResults($number)
            ->orderBy('a.updatedAt')
            ->getQuery()
            ->getResult();
    }
}
