<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\Exception\TooManyLoginAttemptsAuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class SecurityController extends AbstractController
{
    #[Route('/admin/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser() !== null) {
            return $this->redirectToRoute('admin');
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $errorMessage = null;
        if ($error instanceof TooManyLoginAttemptsAuthenticationException) {
            $errorMessage = 'Trop de tentatives. Attendez quelques minutes avant de réessayer.';
        } elseif ($error instanceof CustomUserMessageAccountStatusException) {
            $errorMessage = 'Ce compte est désactivé.';
        } elseif ($error !== null) {
            $errorMessage = 'Identifiants refusés ou compte désactivé. Vérifiez le courriel et le mot de passe, puis réessayez.';
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $error,
            'error_message' => $errorMessage,
        ]);
    }

    #[Route('/admin/deconnexion', name: 'app_logout')]
    public function logout(): never
    {
        throw new \LogicException('La déconnexion est interceptée par le pare-feu.');
    }
}
