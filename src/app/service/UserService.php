<?php

namespace App\Service;

use App\Repository\UserRepository;

class UserService
{
    private static  $userService = null;
    private function __construct() {}
    public static function getInstance()
    {
        if (self::$userService === null) {
            self::$userService = new self();
        }
        return self::$userService;
    }

    public function authenticate(string $email, string $password)
    {
        $userRepository = UserRepository::getInstance();
        $user = $userRepository->findUserByEmail($email);
        if ($user && password_verify($password, $user->getPassword())) {
           $_SESSION['user_id'] = $user->getId();
           $_SESSION['role'] = $user->getRole();
           header("Location: /");
           exit();
        }else{
            header('Location: /error');
        }
    }
}
