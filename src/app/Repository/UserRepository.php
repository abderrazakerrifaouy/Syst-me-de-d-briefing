<?php

namespace App\Repository;

use App\Dao\UserDao;
use App\Mapper\UserMapper;

class UserRepository
{
    private static  $userRepository = null;
    private function __construct() {}
    public static function getInstance()
    {
        if (self::$userRepository === null) {
            self::$userRepository = new self();
        }
        return self::$userRepository;
    }

    public function findUserByEmail($email)
    {
        $userMapper = UserMapper::getInstance();
        $userDao = UserDao::getInstance(); 
        $userData = $userDao->Login($email);
        if ($userData === false) {
           return false;
        }
        return $userMapper->mapToUser($userData);
    }
}