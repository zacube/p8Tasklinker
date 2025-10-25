<?php

namespace App\Controller;

use App\Entity\Project;
use App\Enum\TaskStatus;
use App\Form\ProjectType;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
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

    #[Route('/project/new', name: 'app_project_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $manager, LoggerInterface $logger): Response
    {
        $project = new Project();
        $project->setStatus(true); // on impose un statut au projet courant

        $logger->info('Création d’un nouveau projet', ['project' => $project]);

        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($project);
            $manager->flush();

            return $this->redirectToRoute('app_project_detail', ['id' => $project->getId() ]);
        }

        return $this->render('project/new.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
        ]);
    }

    #[Route('/project/{id}', name: 'app_project_detail')]
    public function detail(Project $project): Response
    {
        $team = $project->getTeam();
        $tasks = $project->getTasks();
        $todo = [];
        $doing = [];
        $done = [];
        foreach ($tasks as $task) {
            match ($task->getStatus()) {
                TaskStatus::ToDo => $todo[] = ['task' => $task],
                TaskStatus::Doing => $doing[] = ['task' => $task],
                TaskStatus::Done => $done[] = ['task' => $task],
                default => null,
            };
        }

        return $this->render('project/detail.html.twig', [
            'project' => $project,
            'todo' => $todo,
            'doing' => $doing,
            'done' => $done,
        ]);
    }

    #[Route('/project/{id}/edit', name: 'app_project_edit')]
    public function edit(Project $project, Request $request, EntityManagerInterface $manager): Response
    {
        $form = $this->createForm(ProjectType::class, $project);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $manager->flush(); // inutile de persister : $project existe déjà
            $this->addFlash('success', 'Projet modifié avec succès.');

            return $this->redirectToRoute('app_project_index');
        }

        return $this->render('project/new.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
        ]);
    }


    #[Route('/project/{id}/confirm-delete', name: 'app_project_confirm_delete')]
    public function confirmDelete(Project $project): Response
    {
        return $this->render('project/confirm_delete.html.twig', [
            'project' => $project,
        ]);
    }

    #[Route('/project/{id}/delete', name: 'app_project_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Project $project, EntityManagerInterface $manager): Response
    {
        // Vérifier si l'entité existe
        if (!$project) {
            $this->addFlash('warning', 'Projet non trouvé.');
            return $this->redirectToRoute('app_project_index');
        }

        $manager->remove($project);
        $manager->flush();

        $this->addFlash('success', 'Projet supprimé avec succès.');
        return $this->redirectToRoute('app_project_index');
    }
}
