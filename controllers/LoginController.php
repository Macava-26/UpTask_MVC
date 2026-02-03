<?php

namespace Controllers;

use Classes\Email;
use MVC\Router;
use Model\Usuario;

class LoginController
{
    public static function login(Router $router)
    {
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Aquí podrías agregar validaciones y llenar $alertas si es necesario
            $auth = new Usuario($_POST);

            $alertas = $auth->validarLogin();

            if(empty($alertas)) {
                $usuario = Usuario::where('email',$auth->email);
                if(!$usuario) {
                    Usuario::setAlerta('error', 'El Usuario No Existe');
                }
                if(!$usuario->confirmado) {
                    Usuario::setAlerta('error', 'El Usuario No Ha cofirmado su cuenta');
                } else {
                    if( password_verify($_POST['password'],$usuario->password)) {
                        //Inicio de sesion
                        session_start();
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;
                        
                        //reeedirecionar
                        header('Location: /dashboard');
                        
                        debuguear($_SESSION);

                    } else {
                        Usuario::setAlerta('error', 'El Password es Incorrecto');
                    }
                }
            // debuguear($usuario);
                }

            
        }
        $alertas = Usuario::getAlertas();

        //Render a la vista
        $router->render('auth/login', [
            'titulo' => 'Iniciar Sesión',
            'alertas' => $alertas
        ]);
    }
    public static function logout()
    {
        session_start();
        $_SESSION = [];
        header('Location: /');
    }

    public static function crear(Router $router)
    {
        $alertas = [];
        $usuario = new Usuario;


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarCuentaNueva();

            // debuguear($existeUsuario); // Solo se ejecuta al enviar el formulario

            if (empty($alertas)) {
                $existeUsuario = Usuario::where('email', $usuario->email);

                if ($existeUsuario) {
                    Usuario::setAlerta('error', 'El usuario ya esta registrado');
                    $alertas = Usuario::getAlertas();
                } else {
                    //Hashear Password
                    $usuario->hashPassword();

                    //Eliminar Password2

                    unset($usuario->password2);

                    //GENERAR TOKEN
                    $usuario->crearToken();

                    $usuario->confirmado = 0;

                    //Crear Nuevo Usuario
                    $resultado = $usuario->guardar();

                    //Enviar email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);

                    $email->enviarConfirmacion();

                    // debuguear($email);


                    if ($resultado) {
                        header('Location: /mensaje');
                    }
                }
            }
        }


        //Render a la vista
        $router->render('auth/crear', [
            'titulo' => 'Crea tu cuenta',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }


    public static function olvidar(Router $router)
    {
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = new Usuario($_POST);
            $alertas = $usuario->validarEmail();

            if (empty($alertas)) {
                $usuario = Usuario::where('email', $usuario->email);

                if ($usuario && $usuario->confirmado) {

                    //Generar Token
                    $usuario->crearToken();
                    unset($usuario->password2);


                    $usuario->guardar();

                    $email = new Email($usuario->email, $usuario->nombre,  $usuario->token);
                    $email->enviarInstrucciones();


                    Usuario::setAlerta('exito', 'Hemos enviado las Instrucciones a tu correo');
                } else {
                    Usuario::setAlerta('error', 'El usuario no existe o cuenta sin confirmar');
                }
                // debuguear($usuario);
            }
        }
        $alertas = Usuario::getAlertas();

        $router->render('auth/olvide', [
            'titulo' => 'Olvide mi Password',
            'alertas' => $alertas
        ]);
    }

    public static function restablecer(Router $router)
    {
        $token = s($_GET['token']);
        $mostrar = true;

        if (!$token) header('Location: /');


        //Identificar usuario por Token
        $usuario = Usuario::where('token', $token);

        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token No valido');
            $mostrar = false;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            //Actualizar Password
            $usuario->sincronizar($_POST);

            //vALIDAR Nuevo Password
            $alertas = $usuario->validarPassword();

            if (empty($alertas)) {
                //hashear password
                $usuario->hashPassword();
                //Eliminar Token
                $usuario->token = null;


                //Guardar Password en DB
                $resultado = $usuario->guardar();


                if ($resultado) {
                    header('Location: /');
                }
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/restablecer', [
            'titulo' => 'Restablecer Password',
            'alertas' => $alertas,
            'mostrar' => $mostrar
        ]);
    }

    public static function mensaje(Router $router)
    {
        $router->render('auth/mensaje', [
            'titulo' => 'Cuenta Creada Exitosamente'
        ]);
    }

    public static function confirmar(Router $router)
    {

        $token = s($_GET['token']);

        if (!$token) header('Location: /');

        //Encontrar usuario por Token
        $usuario = Usuario::where('token', $token);

        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token No Valido');
        } else {
            //confirmar cuenta
            $usuario->confirmado = 1;
            $usuario->token = null;
            unset($usuario->password2);

            $usuario->guardar();

            Usuario::setAlerta('exito', 'Cuenta Confirmada');
        }

        $alertas = Usuario::getAlertas();


        $router->render('auth/confirmar', [
            'titulo' => 'Confirmar tu Cuenta',
            'alertas' => $alertas
        ]);
    }
}
