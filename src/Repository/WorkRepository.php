<?php

namespace App\Repository;

use App\Entity\Work;
use Doctrine\Persistence\ManagerRegistry;
use SweetSallyBe\Helpers\Repository\AbstractRepository;

/**
 * @extends AbstractRepository<Work>
 *
 * @method Work|null find($id, $lockMode = null, $lockVersion = null)
 * @method Work|null findOneBy(array $criteria, array $orderBy = null)
 * @method Work[]    findAll()
 * @method Work[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class WorkRepository extends AbstractRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Work::class);
    }

    /**
     * @return Work[]
     */
    public function getMostRecentWorks(int $number = 10): array
    {
        return $this->createQueryBuilder('w')
            ->setMaxResults($number)
            ->orderBy('w.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
