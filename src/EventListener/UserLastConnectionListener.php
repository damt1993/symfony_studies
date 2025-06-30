<?php

namespace App\EventListener;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;

final class UserLastConnectionListener
{
    public function __construct(readonly private EntityManagerInterface $manager)
    {
        
    }
    #[AsEventListener(event: 'security.interactive_login')]
    public function onSecurityInteractiveLogin(InteractiveLoginEvent $event): void
    {
        $user = $event->getAuthenticationToken()->getUser();
        if ($user instanceof User){
            $user->setLastConnectedAt(new \DateTimeImmutable());
            $this->manager->flush();
        }
    }
}
