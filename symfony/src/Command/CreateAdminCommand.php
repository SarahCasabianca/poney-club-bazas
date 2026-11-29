<?php

namespace App\Command;

use App\Entity\Admin;
use App\Repository\AdminRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:admin:create',
    description: 'Create the administrator account'
)]
class CreateAdminCommand extends Command
{
    // Initialize the CreateAdminCommand object and its default values.
    public function __construct(
        private EntityManagerInterface $entityManager,
        private AdminRepository $adminRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    // Create an admin account from the command line.

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = (string) $io->ask('Administrator email');
        // Check this condition before continuing.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Please enter a valid email address.');

            return Command::FAILURE;
        }

        // Check this condition before continuing.
        if ($this->adminRepository->findOneBy(['email' => $email])) {
            $io->error('An administrator already exists with this email.');

            return Command::FAILURE;
        }

        $pseudo = (string) $io->ask('Administrator display name');
        // Check this condition before continuing.
        if (trim($pseudo) === '') {
            $io->error('The display name cannot be empty.');

            return Command::FAILURE;
        }

        $question = new Question('Password (hidden): ');
        $question->setHidden(true);
        $question->setHiddenFallback(false);
        $password = (string) $io->askQuestion($question);

        // Check this condition before continuing.
        if (strlen($password) < 12) {
            $io->error('Use a password with at least 12 characters.');

            return Command::FAILURE;
        }

        $admin = (new Admin())
            ->setEmail($email)
            ->setPseudo($pseudo);

        $admin->setPassword($this->passwordHasher->hashPassword($admin, $password));

        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success('Administrator account created.');

        return Command::SUCCESS;
    }
}
