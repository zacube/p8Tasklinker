<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[Route('/project', name: 'app_project')]
    public function index(): Response
    {
        return $this->render('project/index.html.twig', [

        ]);
    }


    #[Route('/project/{id}/detail', name: 'app_project_detail')]
    public function detail(request $request): Response
    {
        return $this->render('project/detail.html.twig', [

        ]);
    }
}
