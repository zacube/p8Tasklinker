<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Repository\EmployeeRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/employee', name: 'app_employee_')]
final class EmployeeController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(EmployeeRepository $employeeRepository): Response
    {
        $employees = $employeeRepository->findAll();

        return $this->render('employee/index.html.twig', [
            'employees' => $employees
        ]);
    }

    #[Route('/{id}/edit', name: 'edit')]
    public function edit(int $id, EmployeeRepository $employeeRepository, Request $request): Response
    {
        $employee = $employeeRepository->find($id);
        return $this->render('employee/edit.html.twig', [
            'employee' => $employee
        ]);
    }

    #[Route('/{id}/delete', name: 'delete')]
    public function delete(): Response
    {
        return $this->render('employee/delete.html.twig', [
        ]);
    }
}
