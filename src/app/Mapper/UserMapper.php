<?php 

namespace App\Mapper;

use App\Models\Admin;

class UserMapper
{
    private static  $userMapper = null;
    private function __construct() {}
    public static function getInstance()
    {
        if (self::$userMapper === null) {
            self::$userMapper = new self();
        }
        return self::$userMapper;
    }

    public function mapToUser( $data)
     {
    //     var_dump($data);
        return new Admin(
            $data['id'],
            $data['firstname'],
            $data['lastname'],
            $data['email'],
            $data['password'],
            $data['role']
        );
    }
}