<?php

namespace App\Controller;

use App\Entity\Employee;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/employee', name: 'app_employee_')]
final class EmployeeController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(): Response
    {
        return $this->render('employee/index.html.twig', [
        ]);
    }

    #[Route('/{id}/detail', name: 'detail')]
    public function detail(Employee $employee): Response
    {
        return $this->render('employee/detail.html.twig', [
        ]);
    }
}
