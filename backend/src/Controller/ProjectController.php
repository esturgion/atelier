<?php

namespace App\Controller;

use App\DTO\ProjectCreateDto;
use App\Service\DevelopmentUserProvider;
use App\Service\ProjectService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'app_project')]
final class ProjectController extends AbstractController
{
    #[Route('/project/create', name: '_create', methods: ['POST'])]
    public function create(
        Request $request,
        ProjectService $projectService,
        // le temps du développement
        DevelopmentUserProvider $userProvider,
    ): JsonResponse {
        try {
            $data = json_decode(
                $request->getContent(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            return $this->json([
                'message' => 'Le JSON envoyé est invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $dto = new ProjectCreateDto();
        $dto->title = $data['title'] ?? null;
        $dto->description = $data['description'] ?? null;

        $project = $projectService->create(
            $dto,
            // $this->getUser()
            $userProvider->getUser()
        );

        return $this->json([
            'id' => $project->getId(),
            'title' => $project->getTitle(),
        ], Response::HTTP_CREATED);
    }
}
