<?php
// products.php - Router para manejar las rutas de productos (CRUD completo)
require_once "../controllers/ProductController.php";  // Incluir controlador de productos

// Obtener la acción desde parámetros GET (?action=read, ?action=create, etc.)
// Si no se proporciona acción, usa string vacío como valor por defecto
$action = $_GET['action'] ?? '';

// Crear instancia del controlador de productos
// El controlador manejará la lógica de CRUD de productos
$controller = new ProductController();

// Switch para dirigir cada acción al método correspondiente del controlador
switch($action) {
    case "create":
        // Crear nuevo producto - Datos vienen en el body como JSON
        $data = json_decode(file_get_contents("php://input"), true);
        $controller->create($data);
        break;
        
    case "read":
        // Leer productos - Puede incluir filtros via parámetros GET
        // Ejemplo: products.php?action=read&categoria=electronica&precio_min=100
        $controller->read();
        break;
        
    case "update":
        // Actualizar producto existente - Datos vienen en el body como JSON
        $data = json_decode(file_get_contents("php://input"), true);
        $controller->update($data['id'], $data);  // Pasar ID y datos completos
        break;
        
    case "delete":
        // Eliminar producto - ID viene en el body como JSON
        $data = json_decode(file_get_contents("php://input"), true);
        $controller->delete($data['id']);  // Pasar solo el ID
        break;
        
    default:
        // Acción no reconocida - retornar error en formato JSON
        echo json_encode(["error" => "Acción no válida"]);
}