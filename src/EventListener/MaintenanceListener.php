<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Twig\Environment;

final class MaintenanceListener
{
    public const IS_MAINTENANCE = false;

    public function __construct(private readonly Environment $twig)
    {
        
    }

    #[AsEventListener(priority:2000)]
    public function onRequestEvent(RequestEvent $event): void
    {
        if (self::IS_MAINTENANCE){
            $response = new Response($this->twig->render(name: 'maintenance.html.twig'));
            $event->setResponse($response);
        }
    }

//    #[AsEventListener(event: KernelEvents::REQUEST, priority: 2000)]
//    public function onKernelRequest(RequestEvent $event){
//        if(self::IS_MAINTENANCE){
//            $response = new Response($this->twig->render(name: 'maintenance.html.twig'));
//            $event->setResponse($response);
//        }
//    }
}
