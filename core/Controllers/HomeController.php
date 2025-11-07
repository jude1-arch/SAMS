<?php

namespace Core\Controllers;

use Core\Middlewares\StudentAuthGuard;
use Core\Renderer;

class HomeController
{
    public function home()
    {
        $authGuard = new StudentAuthGuard();
        $authGuard->check();
        Renderer::view("home/home", [], 'student-layout', ['scroll']);
    }
}
