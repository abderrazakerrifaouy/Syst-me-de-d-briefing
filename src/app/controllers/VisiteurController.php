<?php

namespace App\Controllers;

use Core\View;
use App\Service\UserService;

class VisiteurController
{
    public function login_view()
    {
        View::render('visiteur.login');
    }
    public function login_logick(){
        $userService = UserService::getInstance();
        $email = $_POST['email'];
        $password = $_POST['password'];
        if ($userService->authenticate($email, $password)) {
            echo "Authentication successful.";
        } else {
            echo "Authentication failed.";
        }
    }
    public function error(){
        $error = "error in pass or email";
        View::render('visiteur.login' , ['error'=>$error]);
    }
    public function logout(){
        session_unset();
        session_destroy();
        header("Location: /");
        exit();
    }
}

