<?php

namespace App\Controller;


use App\Entity\Project;
use App\Entity\Task;
use App\Form\TaskType;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    #[Route('project/{id}/task/new', name: 'app_task_new', methods: ['GET', 'POST'])]
    public function new(Request $request, int $id, Project $project, EntityManagerInterface $manager): Response
    {
        $task = new Task();
        $task->setProject($project); // on lie la tâche au projet courant

        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($task);
            $manager->flush();

            return $this->redirectToRoute('app_project_detail', ['id' => $project->getId()]);
        }

        return $this->render('task/new.html.twig', [
            'form' => $form,
            'task' =>$task,
            'project' => $project,
        ]);
    }

    #[Route('task/{id}', name: 'app_task_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Task $task, Request $request, EntityManagerInterface $manager): Response
    {
        $project = $task->getProject();
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($task);
            $manager->flush();

            return $this->redirectToRoute('app_project_detail', ['id' => $project->getId()]);
        }

        return $this->render('task/new.html.twig', [
            'form' => $form->createView(),
            'task' =>$task,
            'project' => $project,
        ]);
    }

    #[Route('task/{id}/delete', name: 'app_task_delete', requirements: ['id' => '\d+'])]
    public function delete(TaskRepository $taskRepository, int $id, EntityManagerInterface $em): Response
    {
        $task = $taskRepository->find($id);
        // Vérifier si l'entité existe
        if (!$task) {
            $this->addFlash('warning', 'Tâche non trouvée.');
            return $this->redirectToRoute('app_project_detail');
        }

        $em->remove($task);
        $em->flush();

        $this->addFlash('success', 'Tâche supprimée avec succès.');
        return $this->redirectToRoute('app_project_detail', [
            'task' => $task]);
    }
}
