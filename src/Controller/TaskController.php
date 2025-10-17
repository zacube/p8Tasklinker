<?php

namespace App\Controller;

use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    #[Route('task/{id}/edit', name: 'app_task_edit')]
    public function index(int $id, TaskRepository $taskRepository): Response
    {
        $task = $taskRepository ->find($id);
        $project = $task->getProject();
        $team = $project->getTeam();
        return $this->render('task/edit.html.twig', [
            'task' => $task,
            'project' => $project,
            'team' => $team,
        ]);
    }
}
