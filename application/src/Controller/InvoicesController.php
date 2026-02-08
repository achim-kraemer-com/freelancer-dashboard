<?php

namespace App\Controller;

use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Invoice;
use App\Form\InvoiceType;
use Doctrine\ORM\EntityManagerInterface;

class InvoicesController extends AbstractController
{
    #[Route('/invoices', name: 'invoices')]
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
        $invoices = $doctrine->getRepository(Invoice::class)->findAll();
        return $this->render('invoices/index.html.twig', ['user' => $user, 'invoices' => $invoices]);
    }

    #[Route('/invoices/new', name: 'invoices_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $invoice = new Invoice();
        $form = $this->createForm(InvoiceType::class, $invoice);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($invoice);
            $em->flush();
            return $this->redirectToRoute('invoices');
        }
        return $this->render('invoices/new.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/invoices/{id}/edit', name: 'invoices_edit')]
    public function edit(Request $request, Invoice $invoice, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(InvoiceType::class, $invoice);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('invoices');
        }
        return $this->render('invoices/edit.html.twig', ['form' => $form->createView(), 'invoice' => $invoice]);
    }

    #[Route('/invoices/{id}/delete', name: 'invoices_delete', methods: ['POST'])]
    public function delete(Request $request, Invoice $invoice, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$invoice->getId(), $request->request->get('_token'))) {
            $em->remove($invoice);
            $em->flush();
        }
        return $this->redirectToRoute('invoices');
    }
}
