<?php

namespace App\Security;

use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
        // Si l'utilisateur est admin, on ne bloque pas
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return;
        }

        // Sinon, on vérifie l'approbation
        if (!$user->isApproved()) {
            throw new CustomUserMessageAccountStatusException(
                'Votre compte doit être validé par un administrateur.'
            );
        }
    }

    public function checkPostAuth(UserInterface $user): void
    {
        // rien ici
    }
}