<?php
// auth.php - Router para manejar las rutas de autenticación
require_once "../config/database.php";      // Incluir configuración de BD
require_once "../controllers/authcontroller.php";  // Incluir controlador de auth

// Obtener la acción desde los parámetros GET (?action=login, ?action=register)
// Si no se proporciona acción, usa string vacío como valor por defecto
$action = $_GET['action'] ?? '';

// Crear instancia del controlador de autenticación
// El controlador manejará la lógica de registro, login, etc.
$controller = new AuthController();

// Switch para dirigir cada acción al método correspondiente del controlador
switch($action) {
    case "register":
        // Manejar registro de nuevo usuario
        // Los datos vienen del formulario via POST (nombre, email, password)
        $controller->register($_POST);
        break;
        
    case "login":
        // Manejar inicio de sesión de usuario existente
        // Los datos vienen del formulario via POST (email, password)
        $controller->login($_POST);
        break;
        
    default:
        // Acción no reconocida - retornar error en formato JSON
        // Esto ocurre si el action no es 'register' o 'login'
        echo json_encode(["error" => "Acción no válida"]);
}