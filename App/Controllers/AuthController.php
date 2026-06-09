<?php

namespace App\Controllers;

use App\Helper\Session;
use App\Models\User;
use \Core\View;
use \Core\Controller;

/**
 * Home controller
 */
class AuthController extends Controller
{
    public function login()
    {
        View::renderTemplate('Users/login.html');
    }

    public function store()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $user = User::where('email', $email)->where('password', $password)->latest()->first();

        $session = Session::getInstance();
        if ($user) {
            $session->login($user);
            header('Location: /borrows');
            exit;
        }

        $session->message("Your email or password is incorrect");
        header('Location: /login');
    }

    public function logout()
    {
        $sesssion = Session::getInstance();
        $isSignedIn = $sesssion->isSignedIn();
        if (!$isSignedIn){
            header('Location: /login');
        }

        $session = Session::getInstance();
        $session->logout();

        header('Location: /login');
        exit;
    }
}
