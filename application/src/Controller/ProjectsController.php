<?php

namespace App\Controller;

use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Project;
use App\Entity\Customer;
use App\Form\ProjectType;
use Doctrine\ORM\EntityManagerInterface;

class ProjectsController extends AbstractController
{
    #[Route('/projects', name: 'projects')]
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
        $projects = $doctrine->getRepository(Project::class)->findBy(['user' => $user->getId()]);
        return $this->render('projects/index.html.twig', ['user' => $user, 'projects' => $projects]);
    }

    #[Route('/projects/new', name: 'projects_new')]
    public function new(Request $request, EntityManagerInterface $em, ManagerRegistry $doctrine): Response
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

        $project = new Project();
        $project->setUser($user); // Assign the current user
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($project);
            $em->flush();
            return $this->redirectToRoute('projects');
        }
        return $this->render('projects/new.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/projects/{id}/edit', name: 'projects_edit')]
    public function edit(Request $request, Project $project, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('projects');
        }
        return $this->render('projects/edit.html.twig', ['form' => $form->createView(), 'project' => $project]);
    }

    #[Route('/projects/{id}', name: 'projects_show')]
    public function show(Project $project): Response
    {
        return $this->render('projects/show.html.twig', ['project' => $project]);
    }

    #[Route('/projects/{id}/delete', name: 'projects_delete', methods: ['POST'])]
    public function delete(Request $request, Project $project, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$project->getId(), $request->request->get('_token'))) {
            $em->remove($project);
            $em->flush();
        }
        return $this->redirectToRoute('projects');
    }
}
