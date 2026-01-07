<?php

namespace Controllers;

use MVC\Router;

class LoginController
{
    public static function login(Router $router)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }

        //Render a la vista
        $router->render('auth/login', [
            'titulo' => 'Iniciar Sesión'
        ]);
    }
    public static function logout()
    {
        echo "desde logout";
    }

    public static function crear(Router $router)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }

        //Render a la vista
        $router->render('auth/crear', [
            'titulo' => 'Crea tu cuenta'
        ]);
    }


    public static function olvidar()
    {
        echo "desde olvidar";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }
    }

    public static function restablecer()
    {
        echo "desde restablecer";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }
    }

    public static function mensaje()
    {
        echo "desde mensaje";
    }

    public static function confirmar()
    {
        echo "desde confirmar";
    }
}

