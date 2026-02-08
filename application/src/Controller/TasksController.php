<?php

namespace App\Controller;

use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\TimeEntry;
use App\Form\TimeEntryType;
use Doctrine\ORM\EntityManagerInterface;

class TasksController extends AbstractController
{
    #[Route('/tasks', name: 'tasks')]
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
        $entries = $doctrine->getRepository(TimeEntry::class)->findAll();
        return $this->render('tasks/index.html.twig', ['user' => $user, 'entries' => $entries]);
    }

    #[Route('/tasks/new', name: 'tasks_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $entry = new TimeEntry();
        $form = $this->createForm(TimeEntryType::class, $entry);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($entry);
            $em->flush();
            return $this->redirectToRoute('tasks');
        }
        return $this->render('tasks/new.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/tasks/{id}/edit', name: 'tasks_edit')]
    public function edit(Request $request, TimeEntry $entry, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(TimeEntryType::class, $entry);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('tasks');
        }
        return $this->render('tasks/edit.html.twig', ['form' => $form->createView(), 'entry' => $entry]);
    }

    #[Route('/tasks/{id}/delete', name: 'tasks_delete', methods: ['POST'])]
    public function delete(Request $request, TimeEntry $entry, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$entry->getId(), $request->request->get('_token'))) {
            $em->remove($entry);
            $em->flush();
        }
        return $this->redirectToRoute('tasks');
    }
}
