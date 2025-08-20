<?php
namespace App\Service;

use App\Repository\AbonnementRepository;
use App\Entity\Notification;
use Doctrine\ORM\EntityManagerInterface;

class AbonnementExpirationNotifier
{
    private $abonnementRepo;
    private $em;

    public function __construct(AbonnementRepository $abonnementRepo, EntityManagerInterface $em)
    {
        $this->abonnementRepo = $abonnementRepo;
        $this->em = $em;
    }

    public function notifyReceptionistForExpiringAbonnements(): void
    {
        $now = new \DateTimeImmutable();
        $limit = $now->modify('+2 days');

        $abonnements = $this->abonnementRepo->createQueryBuilder('a')
            ->where('a.dateFin BETWEEN :now AND :limit')
            ->setParameter('now', $now)
            ->setParameter('limit', $limit)
            ->getQuery()
            ->getResult();

        foreach ($abonnements as $abonnement) {
            $message = sprintf(
                "L'abonnement de %s %s se termine dans moins de 2 jours.",
                $abonnement->getAbonne()->getNom(),
                $abonnement->getAbonne()->getPrenom()
            );
            $notification = new Notification();
            $notification->setMessage($message);
            $notification->setIsRead(false);
            $this->em->persist($notification);
        }
        $this->em->flush();
    }
}