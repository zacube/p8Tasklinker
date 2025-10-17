<?php

namespace App\Controller;

use App\Enum\TaskStatus;
use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[Route('/project', name: 'app_project_index')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $projects = $projectRepository->findAll();
        return $this->render('project/index.html.twig', [
            'projects' => $projects
        ]);
    }

    #[Route('/project/{id}/detail', name: 'app_project_detail')]
    public function detail(int $id, ProjectRepository $projectRepository): Response
    {
        $project = $projectRepository->find($id);
        $team = $project->getTeam();
        $tasks = $project->getTasks();
        $todo = [];
        $doing = [];
        $done = [];
        foreach ($tasks as $task) {
            match ($task->getStatus()) {
                TaskStatus::ToDo => $todo[] = ['task' => $task, 'holder' => $task->getHolder()],
                TaskStatus::Doing => $doing[] = ['task' => $task, 'holder' => $task->getHolder(), 'initials' => $task->getHolder()->getInitials()],
                TaskStatus::Done => $done[] = ['task' => $task, 'holder' => $task->getHolder(), 'initials' => $task->getHolder()->getInitials()],
                default => null,
            };
        }
        $initials = $task->getHolder()->getInitials();

        return $this->render('project/detail.html.twig', [
            'project' => $project,
            'team' => $team,
            'tasks' => $tasks,
            'todo' => $todo,
            'doing' => $doing,
            'done' => $done,
            'initials' => $initials
        ]);
    }
}
