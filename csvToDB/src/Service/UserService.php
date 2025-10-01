<?php
namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class UserService {
    public function __construct(private EntityManagerInterface $em) {}
    public function saveUser($name, $email): void
    {
        $user = new User();
        $user->setName($name);
        $user->setEmail($email);

        $this->em->persist($user);
        $this->em->flush();
    }
}
