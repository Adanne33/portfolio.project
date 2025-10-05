<?php

namespace App\Controllers;

use App\Middleware\Auth;

class LogoutController
{
    public function logout()
    {
        Auth::requireLogin();
        
        $_SESSION = [];

        session_destroy();

        header('Location: /login');
        exit;
    }
}
