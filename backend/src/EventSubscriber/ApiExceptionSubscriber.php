<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Finder\Exception\AccessDeniedException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Validator\Exception\ValidationFailedException;

class ApiExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        // Erreurs de validation du DTO
        if ($exception instanceof ValidationFailedException) {
            $errors = [];

            foreach ($exception->getViolations() as $violation) {
                $errors[] = [
                    'field' => $violation->getPropertyPath(),
                    'message' => $violation->getMessage(),
                ];
            }

            $event->setResponse(new JsonResponse([
                'message' => 'Les données envoyées sont invalides.',
                'errors' => $errors,
            ], 400));

            return;
        }

        // Erreurs HTTP déjà connues de Symfony
        if ($exception instanceof HttpExceptionInterface) {
            $event->setResponse(new JsonResponse([
                'message' => $exception->getMessage(),
            ], $exception->getStatusCode()));

            return;
        }

        // Erreurs métier
        if ($exception instanceof \DomainException) {
            $event->setResponse(new JsonResponse([
                'message' => $exception->getMessage(),
            ], 409));

            return;
        }

        // Erreurs inattendues
        $event->setResponse(new JsonResponse([
            'message' => 'Une erreur interne est survenue.',
        ], 500));

        // Erreurs d'autorisation
        if ($exception instanceof AccessDeniedException) {
            $event->setResponse(new JsonResponse([
                'message' => 'Vous n\'êtes pas autorisé à effectuer cette action.',
            ], 403));

            return;
        }
    }
}
