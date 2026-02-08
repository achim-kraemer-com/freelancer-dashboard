<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;

class LocaleController extends AbstractController
{
    /**
     * Switch the UI locale and redirect back.
     */
    #[Route('/switch-language/{locale}', name: 'switch_locale')]
    public function switch(Request $request, string $locale): Response
    {
        // Only allow supported locales
        $supported = ['en', 'de'];
        if (!in_array($locale, $supported, true)) {
            $locale = 'en';
        }

        $session = $request->getSession();
        if ($session) {
            $session->set('_locale', $locale);
        }

        // Redirect back to the referring page when possible
        $referer = $request->headers->get('referer');
        if ($referer) {
            return new RedirectResponse($referer);
        }

        return $this->redirectToRoute('root');
    }
}
