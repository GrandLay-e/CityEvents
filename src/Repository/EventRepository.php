<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Departement;
use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 *
 * @method Event|null find($id, $lockMode = null, $lockVersion = null)
 * @method Event|null findOneBy(array $criteria, array $orderBy = null)
 * @method Event[]    findAll()
 * @method Event[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
// * @method Event[]    findByCategory(Category $category)
// * @method Event[]    findIncomingEvents()
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    // Ajoute méthodes personnalisées si nécessaire

    public function findByCategory(Category $category){
        return $this->createQueryBuilder('e')
            ->where('e.category = :category')
            ->setParameter('category', $category)
            ->getQuery()
            ->getResult();
    }

    public function findByDepartement(Departement $departement): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.departement = :departement')
            ->setParameter('departement', $departement)
            ->getQuery()
            ->getResult();
    }

    public function findIncomingEvents(){
        return $this->createQueryBuilder('e')
            ->where('e.startAt >= :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.startAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findMatchTextBy(string $criteria, string $text){
        $allowedFields = ['title', 'description', 'location'];

        if (!in_array($criteria, $allowedFields)) {
            throw new \InvalidArgumentException('Champ non autorisé');
        }
        return $this->createQueryBuilder('e')
            ->where('e.' . $criteria . ' LIKE :text')
            ->setParameter('text', '%'.$text.'%')
            ->orderBy('e.startAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findVilles() : array
    {
        return $this->createQueryBuilder('e')
            ->select('DISTINCT e.city')
            ->where('e.location IS NOT NULL')
            ->orderBy('e.city', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return array<int, array{event: Event, participantsCount: int, participationRate: float}>
     */
    public function findForIndexWithParticipationStats(?Category $category, ?string $city, ?Departement $departement, ?string $search): array
    {
        $qb = $this->createQueryBuilder('e')
            ->addSelect('SIZE(e.users) AS participantsCount')
            ->addSelect('CASE WHEN e.capacity > 0 THEN (SIZE(e.users) * 100 / e.capacity) ELSE 0 END AS participationRate')
            ->orderBy('e.startAt', 'ASC');

        if ($search !== null && $search !== '') {
            $qb->andWhere(
                $qb->expr()->orX(
                    'e.title LIKE :search',
                    'e.description LIKE :search',
                    'e.location LIKE :search'
                )
            )->setParameter('search', '%'.$search.'%');
        }

        if ($category !== null) {
            $qb->andWhere('e.category = :category')
                ->setParameter('category', $category);
        }

        if ($city !== null && $city !== '') {
            $qb->andWhere('e.city = :city')
                ->setParameter('city', $city);
        }

        if ($departement !== null) {
            $qb->andWhere('e.departement = :departement')
                ->setParameter('departement', $departement);
        }

        $rows = $qb->getQuery()->getResult();

        return array_map(static function (array $row): array {
            /** @var Event $event */
            $event = $row[0];

            return [
                'event' => $event,
                'participantsCount' => (int) $row['participantsCount'],
                'participationRate' => (float) $row['participationRate'],
            ];
        }, $rows);
    }
}
