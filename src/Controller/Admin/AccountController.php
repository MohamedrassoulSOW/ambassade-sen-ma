<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
#[AdminRoute(path: '/mon-compte', name: 'account')]
final class AccountController extends AbstractController
{
    #[AdminRoute(path: '/', name: 'index')]
    public function index(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $error = null;
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('account-password', $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException();
            }

            $current = $request->request->getString('current_password');
            $new = $request->request->getString('new_password');
            $confirm = $request->request->getString('confirm_password');

            if (!$passwordHasher->isPasswordValid($user, $current)) {
                $error = 'Le mot de passe actuel est incorrect.';
            } elseif (mb_strlen($new) < 12) {
                $error = 'Le nouveau mot de passe doit contenir au moins 12 caractères.';
            } elseif ($new !== $confirm) {
                $error = 'Les deux nouveaux mots de passe ne correspondent pas.';
            } else {
                $user->setPassword($passwordHasher->hashPassword($user, $new));
                $entityManager->flush();
                $this->addFlash('success', 'Votre mot de passe a été modifié.');

                return $this->redirectToRoute('admin_account_index');
            }
        }

        return $this->render('admin/account.html.twig', [
            'account' => $user,
            'error' => $error,
        ]);
    }
}
