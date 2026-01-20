<?php

namespace App\Dao;

use Core\Database;

class UserDao
{
    private static  $userDao = null;
    private function __construct() {}
    public static function getInstance()
    {
        if (self::$userDao === null) {
            self::$userDao = new self();
        }
        return self::$userDao;
    }

    public function Login($email)
    {
        $database = Database::getInstance();
        $stmt = $database->prepare("SELECT * FROM users WHERE email = :email ");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}   