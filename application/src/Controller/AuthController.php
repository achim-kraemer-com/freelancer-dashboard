<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthController extends AbstractController
{
    #[Route('/', name: 'root')]
    public function root(Request $request): Response
    {
        $session = $request->getSession();
        if ($session && $session->get('user_id')) {
            return $this->redirectToRoute('dashboard');
        }
        return $this->render('landing.html.twig');
    }

    #[Route('/register', name: 'register', methods: ['GET','POST'])]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plain = $form->get('password')->getData();
            $user->setPassword($hasher->hashPassword($user, $plain));
            $user->setCreatedAt(new \DateTimeImmutable());
            $em->persist($user);
            $em->flush();
            return $this->redirectToRoute('login');
        }

        return $this->render('auth/register.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/login', name: 'login', methods: ['GET','POST'])]
    public function login(Request $request, ManagerRegistry $doctrine): Response
    {
        // Using a simple session-based login for this example. In production use Symfony Security.
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $user = $doctrine->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($user && password_verify($password, $user->getPassword())) {
                $session = $request->getSession();
                $session->set('user_id', $user->getId());
                $session->set('user_email', $user->getEmail());
                $session->set('user_fullname', $user->getFullName());
                return $this->redirectToRoute('dashboard');
            }
            $error = 'Invalid credentials.';
        }
        return $this->render('auth/login.html.twig', ['error' => $error ?? null]);
    }

    #[Route('/profile', name: 'profile')]
    public function profile(Request $request, ManagerRegistry $doctrine): Response
    {
        $session = $request->getSession();
        $id = $session->get('user_id');
        if (!$id) {
            return $this->redirectToRoute('login');
        }
        $user = $doctrine->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->redirectToRoute('login');
        }
        return $this->render('auth/profile.html.twig', ['user' => $user]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout(Request $request): Response
    {
        $session = $request->getSession();
        $session->invalidate();
        return $this->redirectToRoute('login');
    }

    #[Route('/dashboard', name: 'dashboard')]
    public function dashboard(Request $request, ManagerRegistry $doctrine): Response
    {
        $session = $request->getSession();
        $id = $session->get('user_id');
        if (!$id) {
            return $this->redirectToRoute('login');
        }
        $user = $doctrine->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->redirectToRoute('login');
        }
        return $this->render('dashboard.html.twig', ['user' => $user]);
    }
}
