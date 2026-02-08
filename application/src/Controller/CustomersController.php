<?php

namespace App\Controller;

use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Customer;
use App\Form\CustomerType;
use Doctrine\ORM\EntityManagerInterface;

class CustomersController extends AbstractController
{
    #[Route('/customers', name: 'customers')]
    public function index(Request $request, ManagerRegistry $doctrine): Response
    {
        $session = $request->getSession();
        $id = $session->get('user_id');
        if (!$id) {
            return $this->redirectToRoute('login');
        }
        $user = $doctrine->getRepository(\App\Entity\User::class)->find($id);
        if (!$user) {
            return $this->redirectToRoute('login');
        }
        $customers = $doctrine->getRepository(Customer::class)->findBy(['user' => $user]);
        return $this->render('customers/index.html.twig', ['user' => $user, 'customers' => $customers]);
    }

    #[Route('/customers/new', name: 'customers_new')]
    public function new(Request $request, EntityManagerInterface $em, ManagerRegistry $doctrine): Response
    {
        $session = $request->getSession();
        $id = $session->get('user_id');
        if (!$id) return $this->redirectToRoute('login');
        $user = $doctrine->getRepository(\App\Entity\User::class)->find($id);
        $customer = new Customer();
        $form = $this->createForm(CustomerType::class, $customer);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $customer->setUser($user);
            $em->persist($customer);
            $em->flush();
            return $this->redirectToRoute('customers');
        }
        return $this->render('customers/new.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/customers/{id}/edit', name: 'customers_edit')]
    public function edit(Request $request, Customer $customer, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CustomerType::class, $customer);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('customers');
        }
        return $this->render('customers/edit.html.twig', ['form' => $form->createView(), 'customer' => $customer]);
    }

    #[Route('/customers/{id}', name: 'customers_show')]
    public function show(Customer $customer): Response
    {
        return $this->render('customers/show.html.twig', ['customer' => $customer]);
    }

    #[Route('/customers/{id}/delete', name: 'customers_delete', methods: ['POST'])]
    public function delete(Request $request, Customer $customer, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$customer->getId(), $request->request->get('_token'))) {
            $em->remove($customer);
            $em->flush();
        }
        return $this->redirectToRoute('customers');
    }
}
