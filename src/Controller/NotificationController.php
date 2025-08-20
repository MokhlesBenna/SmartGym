<?php
namespace App\Controller;

use App\Entity\Notification;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NotificationController extends AbstractController
{
    #[Route('/notification/{id}/read', name: 'notification_read', methods: ['POST'])]
    public function read(Notification $notification, EntityManagerInterface $em, Request $request): Response
    {
        $notification->setIsRead(true);
        $em->flush();

        // Redirige vers la page précédente
        $referer = $request->headers->get('referer');
        return $this->redirect($referer ?: $this->generateUrl('admin_dashboard'));
    }
}