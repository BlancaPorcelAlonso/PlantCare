<?php

class UserController {

    // Método para manejar las solicitudes, sirve para controlar la navegación entre vistas desde un solo punto de entrada
    public function handleRequest() {

        // Obtener la acción de la URL
        $action = $_GET["action"] ?? "welcome";
        
        // Enrutamiento básico
        switch ($action) {

            case "login":
                require_once "app/view/login.php";
                break;

            case "register":
                require_once "app/view/register.php";
                break;

            default:
                require_once "app/view/welcome.php";
                break;
        }
    }
}

//controlador