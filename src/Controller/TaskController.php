<?php

namespace App\Controller;


use App\Entity\Project;
use App\Entity\Task;
use App\Form\TaskType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    #[Route('project/{id}/task/new', name: 'app_task_new', methods: ['GET', 'POST'])]
    public function new(Request $request, Project $project, EntityManagerInterface $manager): Response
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
            'task' => $task,
        ]);
    }

    #[Route('task/{id}/edit', name: 'app_task_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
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
            'task' => $task,
        ]);
    }

    #[Route('task/{id}/delete', name: 'app_task_delete', requirements: ['id' => '\d+'])]
    public function delete(Task $task, EntityManagerInterface $em): Response
    {
        $em->remove($task);
        $em->flush();
        $this->addFlash('success', 'Tâche supprimée avec succès.');

        return $this->redirectToRoute('app_project_detail', [
            'id' => $task->getProject()->getId()
        ]);
    }
}
