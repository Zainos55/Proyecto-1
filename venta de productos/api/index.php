<?php
// index.php - Router principal para la API RESTful
// Configurar headers para respuestas JSON
header("Content-Type: application/json; charset=UTF-8");

// Configurar CORS para desarrollo (ajusta en producción)
header("Access-Control-Allow-Origin: *");  // Permitir cualquier origen en desarrollo
header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS");  // Métodos permitidos
header("Access-Control-Allow-Headers: Content-Type, Authorization");  // Headers permitidos

// Incluir controladores necesarios
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';

// Obtener información de la petición HTTP
$method = $_SERVER['REQUEST_METHOD'];      // GET, POST, PUT, DELETE
$uri = $_SERVER['REQUEST_URI'];            // URI completa solicitada
$base = '/venta de productos/api';         // Ruta base del proyecto (ajustar según instalación)
$path = str_replace($base, '', parse_url($uri, PHP_URL_PATH));  // Extraer path sin base
$segments = array_values(array_filter(explode('/', $path)));    // Dividir path en segmentos

// Leer y decodificar datos JSON del body de la petición
$input = json_decode(file_get_contents('php://input'), true);

// Instanciar controladores
$auth = new AuthController();
$productCtrl = new ProductController();

// Ruta raíz: Verificar que la API está funcionando
if(count($segments)===0 || $segments[0]===''){
    echo json_encode(['message'=>'API tienda funcionando']);
    exit;
}

// Router principal basado en el primer segmento de la URL
switch($segments[0]){
    case 'auth':
        // =============================================
        // RUTAS DE AUTENTICACIÓN
        // =============================================
        if($method==='POST' && isset($segments[1]) && $segments[1]==='register'){
            // POST /auth/register - Registrar nuevo usuario
            $auth->register($input);
        } elseif($method==='POST' && isset($segments[1]) && $segments[1]==='login'){
            // POST /auth/login - Iniciar sesión
            $auth->login($input);
        } elseif($method==='POST' && isset($segments[1]) && $segments[1]==='logout'){
            // POST /auth/logout - Cerrar sesión
            $auth->logout();
        } else {
            // Ruta de autenticación no encontrada
            http_response_code(404);
            echo json_encode(['message'=>'Ruta auth no encontrada']);
        }
        break;

    case 'products':
        // =============================================
        // RUTAS DE PRODUCTOS (CRUD COMPLETO)
        // =============================================
        if($method==='GET' && isset($segments[1]) && is_numeric($segments[1])){
            // GET /products/{id} - Obtener producto específico por ID
            $productCtrl->get(intval($segments[1]));
        } elseif($method==='GET'){
            // GET /products - Listar todos los productos (con filtros opcionales)
            // Soporta parámetros query: ?q=busqueda&categoria=electronica
            $query = [];
            if(isset($_GET['q'])) $query['q'] = $_GET['q'];
            if(isset($_GET['categoria'])) $query['categoria'] = $_GET['categoria'];
            $productCtrl->list($query);
        } elseif($method==='POST'){
            // POST /products - Crear nuevo producto
            $productCtrl->create($input);
        } elseif($method==='PUT' && isset($segments[1]) && is_numeric($segments[1])){
            // PUT /products/{id} - Actualizar producto existente
            $productCtrl->update(intval($segments[1]), $input);
        } elseif($method==='DELETE' && isset($segments[1]) && is_numeric($segments[1])){
            // DELETE /products/{id} - Eliminar producto
            $productCtrl->delete(intval($segments[1]));
        } else {
            // Ruta de productos no encontrada
            http_response_code(404);
            echo json_encode(['message'=>'Ruta products no encontrada']);
        }
        break;

    default:
        // Ruta no reconocida - Retornar 404
        http_response_code(404);
        echo json_encode(['message'=>'Ruta no encontrada']);
        break;
}