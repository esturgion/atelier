<?php

namespace App\Controller;

use App\DTO\ProjectCreateDto;
use App\DTO\ProjectEditDto;
use App\Entity\Project;
use App\Security\ProjectVoter;
use App\Service\DevelopmentUserProvider;
use App\Service\ProjectService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Exception\NotEncodableValueException;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/project', name: 'app_project')]
final class ProjectController extends AbstractController
{
    #[Route('/create', name: '_create', methods: ['POST'])]
    public function create(
        Request $request,
        ProjectService $projectService,
        SerializerInterface $serializer,
        // le temps du développement
        DevelopmentUserProvider $userProvider,
    ): JsonResponse {
        try {
            $dto = $serializer->deserialize(
                $request->getContent(),
                ProjectCreateDto::class,
                'json'
            );
        } catch (NotEncodableValueException $e) {
            return $this->json([
                'message' => 'Le JSON envoyé est invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $project = $projectService->create(
            $dto,
            // $this->getUser()
            $userProvider->getUser()
        );

        return $this->json([
            'id' => $project->getId(),
            'title' => $project->getTitle(),
            'description' => $project->getDescription(),
            'message' => 'Le projet créé avec succès',
        ], Response::HTTP_CREATED);
    }

    #[Route('/edit/{project}', name: '_edit', methods: ['PATCH'])]
    public function edit(
        Project $project,
        Request $request,
        ProjectService $projectService,
        SerializerInterface $serializer,
        // le temps du développement
        DevelopmentUserProvider $userProvider,
    ): JsonResponse {
        // $this->denyAccessUnlessGranted(
        //     ProjectVoter::EDIT,
        //     $project
        // );
        try {
            $dto = $serializer->deserialize(
                $request->getContent(),
                ProjectEditDto::class,
                'json'
            );
        } catch (NotEncodableValueException $e) {
            return $this->json([
                'message' => 'Le JSON envoyé est invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $project = $projectService->edit(
            $dto,
            $project,
            // $this->getUser()
            $userProvider->getUser()
        );

        return $this->json([
            'id' => $project->getId(),
            'title' => $project->getTitle(),
            'description' => $project->getDescription(),
            'message' => 'Le projet modifié avec succès',
        ], Response::HTTP_OK);
    }

    #[Route('/archive/{project}', name: '_archive', methods: ['PATCH'])]
    public function archive(
        Project $project,
        ProjectService $projectService,
    ): JsonResponse {
        // $this->denyAccessUnlessGranted(
        //     ProjectVoter::ARCHIVE,
        //     $project
        // );

        $project = $projectService->archiveProject($project);

        return $this->json([
            'id' => $project->getId(),
            'title' => $project->getTitle(),
            'description' => $project->getDescription(),
            'message' => 'Le projet a été archivé',
        ], Response::HTTP_OK);
    }

    #[Route('/activate/{project}', name: '_activate', methods: ['PATCH'])]
    public function activate(
        Project $project,
        ProjectService $projectService,
    ): JsonResponse {
        // $this->denyAccessUnlessGranted(
        //     ProjectVoter::ARCHIVE,
        //     $project
        // );

        $project = $projectService->activateProject($project);

        return $this->json([
            'id' => $project->getId(),
            'title' => $project->getTitle(),
            'description' => $project->getDescription(),
            'message' => 'Le projet ré-activé',
        ], Response::HTTP_OK);
    }
}
