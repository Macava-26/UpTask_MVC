<?php

namespace Controllers;

use Model\Proyecto;
use Model\Usuario;
use MVC\Router;

class DashboardController
{
    public static function index(Router $router)
    {
        session_start();
        isAuth();
        $id = $_SESSION['id'];
        $proyecto = Proyecto::belongsTo('propietarioId', $id);

        $router->render('dashboard/index', [
            'titulo' => 'Proyectos',
            'proyecto' => $proyecto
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
        if (!$token) header('Location: /dashboard');

        $proyecto = Proyecto::where('url', $token);
        if ($proyecto->propietarioId !== $_SESSION['id']) {
            if (!$token) header('Location: /dashboard');
        }


        $router->render('dashboard/proyecto', [
            'titulo' => $proyecto->proyecto
        ]);
    }

    public static function perfil(Router $router)
    {
        session_start();
        isAuth();
        $alertas = [];

        $usuario = Usuario::find($_SESSION['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario->sincronizar($_POST);

            $alertas = $usuario->validar_perfil();
            if (empty($alertas)) {

                $existeUsuario = Usuario::where('email', $usuario->email);

                if ($existeUsuario && $existeUsuario->id !== $usuario->id) {
                    //Mensaje de error
                    Usuario::setAlerta('error', 'El Correo ya esta registrado ');
                    $alertas = $usuario->getAlertas();
                } else {
                    //guardar usuario
                    $usuario->guardar();

                    Usuario::setAlerta('exito', 'Guardado Correctamente');
                    $alertas = $usuario->getAlertas();

                    $_SESSION['nombre'] = $usuario->nombre;
                }
            }
        }

        $router->render('dashboard/perfil', [
            'titulo' => 'Perfil',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    public static function cambiar_password(Router $router)
    {
        session_start();
        isAuth();

        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = Usuario::find($_SESSION['id']);

            //Sincronizar con los datos del Usuario
            $usuario->sincronizar($_POST);

            $alertas = $usuario->nuevo_password();

            if (empty($alertas)) {

                $resultado = $usuario->comprobar_password();

                if ($resultado) {

                    $usuario->password = $usuario->password_nuevo;

                    //Eliminar propiedades extras de Password
                    unset($usuario->password_actual);
                    unset($usuario->password_nuevo);


                    //Hashear nuevo password
                    $usuario->hashPassword();

                    //Actualizar Password
                    $resultado = $usuario->guardar();

                    if ($resultado) {
                        Usuario::setAlerta('exito', 'Password Actualizado Correctamente');
                        $alertas = $usuario->getAlertas();
                    }

                } else {
                    Usuario::setAlerta('error', 'Password Incorrecto');
                    $alertas = $usuario->getAlertas();
                }
                // debuguear($resultado);
            }
        }


        $router->render('dashboard/cambiar-password', [
            'titulo' => 'Cambiar Password',
            'alertas' => $alertas
        ]);
    }
}
