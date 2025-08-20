<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use App\Security\LoginFormAuthenticator;

class SecurityController extends AbstractController
{
    public const AUTHENTICATION_ERROR = 'authentication_error';

    #[Route(path: '/', name: 'app_login')]
    public function login(Request $request, AuthenticationUtils $authenticationUtils): Response
    {
        $user = $this->getUser();

        if ($user) {
            $roles = $user->getRoles();

            if (in_array('ROLE_ADMIN', $roles, true)) {
                return $this->redirectToRoute('admin_dashboard');
            }

            if (in_array('ROLE_RECEPTIONIST', $roles, true)) {
                return $this->redirectToRoute('receptionist_home');
            }
        }

        // Check error from session (manual error message from authenticator)
        $session = $request->getSession();
        $customError = $session->get(LoginFormAuthenticator::AUTHENTICATION_ERROR);
        if ($customError) {
            $session->remove(LoginFormAuthenticator::AUTHENTICATION_ERROR);
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $customError ?: $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Logout is handled by Symfony firewall.');
    }

    #[Route(path: '/profile', name: 'user_profile')]
    public function profile(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $template = 'profile/adminProfile.html.twig';
        } elseif (in_array('ROLE_RECEPTIONIST', $user->getRoles(), true)) {
            $template = 'profile/receptionistProfile.html.twig';
        } else {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce profil.');
        }

        return $this->render($template, [
            'user' => $user,
        ]);
    }
}
