<?php
// src/Service/RegistrationService.php
namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationService
{
    public function __construct(
        private EntityManagerInterface      $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function register(User $user, string $plainPassword): void
    {
        // Hacher le mot de passe avant de l'enregistrer
        $hashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
        $user->setPassword($hashedPassword);

        // Enregistrer en base de données
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }
}