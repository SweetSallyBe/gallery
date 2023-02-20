<?php

namespace App\ApiPlatform;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Repository\ArtistRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use JetBrains\PhpStorm\ArrayShape;
use Psr\Log\LoggerInterface;
use Symfony\Component\Serializer\NameConverter\NameConverterInterface;

class ArtistSearchFilter extends AbstractFilter
{
    public const PROPERTY_FRONT = 'front';
    private ArtistRepository $artistRepository;

    public function __construct(ManagerRegistry $managerRegistry, ?ArtistRepository $artistRepository = null,
        LoggerInterface $logger = null, ?array $properties = null, ?NameConverterInterface $nameConverter = null
    ) {
        parent::__construct($managerRegistry, $logger, $properties, $nameConverter);
        $this->artistRepository = $artistRepository;
    }

    protected function filterProperty(string $property, $value, QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, Operation $operation = null, array $context = []
    ): void {
        if ($property !== self::PROPERTY_FRONT) {
            return;
        }
        $alias = $queryBuilder->getRootAliases()[0];
        $frontQuery = $this->artistRepository->getFrontQuery($alias);
        $orderBys = $frontQuery->getDQLPart('orderBy');
        $firstOrder = false;
        foreach ($orderBys as $orderBy) {
            $obp = $orderBy->getParts();
            foreach ($obp as $part) {
                $partsArray = explode(' ', $part);
                $field = $partsArray[0];
                $order = $partsArray[1];
                if ($firstOrder) {
                    $queryBuilder->orderBy($field, $order);
                } else {
                    $queryBuilder->addOrderBy($field, $order);
                    $firstOrder = true;
                }
            }
        }
    }

    #[ArrayShape([self::PROPERTY_FRONT => "array"])]
    public function getDescription(string $resourceClass): array
    {
        return [
            self::PROPERTY_FRONT => [
                'property' => null,
                'type'     => 'bool',
                'required' => false,
                'openapi'  => [
                    'description' => 'Get result for the front, latest first'
                ]
            ]
        ];
    }
}
