<?php
namespace App\EventSubscriber;

use App\Repository\NotificationRepository;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Twig\Environment;

class NotificationGlobalSubscriber implements EventSubscriberInterface
{
    private $twig;
    private $notificationRepo;

    public function __construct(Environment $twig, NotificationRepository $notificationRepo)
    {
        $this->twig = $twig;
        $this->notificationRepo = $notificationRepo;
    }

    public function onKernelController(ControllerEvent $event)
    {
        $notifications = $this->notificationRepo->findBy(['isRead' => false], ['createdAt' => 'DESC']);
        $this->twig->addGlobal('notifications', $notifications);
    }

    public static function getSubscribedEvents()
    {
        return [
            'kernel.controller' => 'onKernelController',
        ];
    }
}