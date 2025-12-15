<?php

namespace App\Controller;

use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

#[Route('/admin/tasks')]
#[IsGranted('ROLE_ADMIN')]
final class AdminTaskController extends AbstractController
{
    private TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    #[Route('/', name: 'admin_tasks')]
    public function index(): Response
    {
        $tasks = $this->taskRepository->findAll();

        return $this->render('admin_tasks/index.html.twig', [
            'tasks' => $tasks,
        ]);
    }
}
