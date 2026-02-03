<?php

namespace Controllers;

use MVC\Router;
use Model\Proyecto;

class DashboardController
{
    public static function index(Router $router)
    {

        session_start();

        isAuth();




        $router->render('dashboard/index', [
            'titulo' => 'Proyectos'
        ]);
    }

    public static function crear_proyecto(Router $router)
    {

        session_start();
        isAuth();
        $alertas = [];


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $proyecto = new Proyecto($_POST);
            //Validar
            $alertas = $proyecto->validarProyecto();

            if (empty($alertas)) {
                //Generar URL Unica
                $hash = md5(uniqid());
                $proyecto->url = $hash;

                //Almacenar Dueño de Proyecto
                $proyecto->propietarioId = $_SESSION['id'];


                //Guardar el Proyecto
                $proyecto->guardar();

                //Reedireccionar
                header('Location: /proyecto?id=' . $proyecto->url);
            }
        }

        $router->render('dashboard/crear-proyectos', [
            'alertas' => $alertas,
            'titulo' => 'Crear Proyectos'
        ]);
    }



    public static function proyecto(Router $router)
    {
        session_start();
        isAuth();

        //Vista del Administrador de Proyecto
        $token = $_GET['id'];
        if(!$token) header('Location: /dashboard');

        $proyecto = Proyecto::where('url',$token);
        debuguear($proyecto);


        $router->render('dashboard/proyecto', [
            'titulo' => 'Nombre del Proyecto'
        ]);
    }

    public static function perfil(Router $router)
    {


        $router->render('dashboard/perfil', [
            'titulo' => 'Perfil'
        ]);
    }
}
