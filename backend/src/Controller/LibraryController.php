<?php

namespace App\Controller;

use App\DTO\LibraryDto\LibraryCreateDto;
use App\DTO\LibraryDto\LibraryEditDto;
use App\Entity\Library;
use App\Entity\Project;
use App\Security\LibraryVoter;
use App\Service\DevelopmentUserProvider;
use App\Service\LibraryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Exception\NotEncodableValueException;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/library', name: 'app_library')]
final class LibraryController extends AbstractController
{
    #[Route('/create', name: '_create', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
        LibraryService $libraryService,
        // le temps du développement
        DevelopmentUserProvider $userProvider,
    ): JsonResponse {
        //  $this->denyAccessUnlessGranted(
        //     LibraryVoter::CREATE,
        //     new Library()
        // );
        try {
            $dto = $serializer->deserialize(
                $request->getContent(),
                LibraryCreateDto::class,
                'json'
            );
        } catch (NotEncodableValueException $e) {
            return $this->json([
                'message' => 'Le JSON envoyé est invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $library = $libraryService->create(
            $dto,
            // $this->getUser()
            $userProvider->getUser()
        );

        return $this->json([
            'library' => $library,
            'message' => 'La collection a été créée avec succès',
        ], Response::HTTP_CREATED, [], [
            'groups' => ['library:read'],
        ]);
    }

    #[Route('/edit/{library}', name: '_edit', methods: ['PATCH'])]
    public function edit(
        Library $library,
        Request $request,
        LibraryService $libraryService,
        SerializerInterface $serializer,
        // le temps du développement
        DevelopmentUserProvider $userProvider,
    ): JsonResponse {
        //  $this->denyAccessUnlessGranted(
        //     LibraryVoter::EDIT,
        //     $library
        // );
        try {
            $dto = $serializer->deserialize(
                $request->getContent(),
                LibraryEditDto::class,
                'json'
            );
        } catch (NotEncodableValueException $e) {
            return $this->json([
                'message' => 'Le JSON envoyé est invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $library = $libraryService->edit(
            $dto,
            $library,
            // $this->getUser()
            $userProvider->getUser()
        );

        return $this->json([
            'library' => $library,
            'message' => 'La collection est modifiée avec succès',
        ], Response::HTTP_CREATED, [], [
            'groups' => ['library:read'],
        ]);
    }

    #[Route('/add/{library}/project/{project}', name: '_add_project', methods: ['POST'])]
    public function addProjectToLibrary(
        Library $library,
        Project $project,
        LibraryService $libraryService,
        // le temps du développement
        DevelopmentUserProvider $userProvider,
    ): JsonResponse {
        //  $this->denyAccessUnlessGranted(
        //     LibraryVoter::EDIT,
        //     $library
        // );

        // $user = $this->getUser();
        $user = $userProvider->getUser();

        $libraryService->addProjectToLibrary($user, $library, $project);

        return $this->json([
            'message' => 'Projet ajouté à la collection',
        ], Response::HTTP_CREATED);
    }
}
