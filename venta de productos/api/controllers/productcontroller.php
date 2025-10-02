<?php
// ProductController.php - Controlador para operaciones CRUD de productos
require_once __DIR__ . '/../models/product.php';    // Incluir modelo de producto
require_once __DIR__ . '/../config/database.php';   // Incluir configuración de BD

class ProductController {
    private $dbConn;  // Conexión a la base de datos

    // Constructor: inicializa la conexión a la base de datos
    public function __construct(){
        $database = new Database();                 // Crear instancia de Database
        $this->dbConn = $database->getConnection(); // Obtener conexión PDO
    }

    // Leer todos los productos con filtros opcionales
    public function read() {
        // Establecer header para respuestas JSON
        header('Content-Type: application/json');
        
        // Recoger filtros desde parámetros GET
        $filters = [];
        if(isset($_GET['q'])) $filters['q'] = $_GET['q'];                          // Búsqueda por texto
        if(isset($_GET['categoria'])) $filters['categoria'] = $_GET['categoria'];  // Filtro por categoría
        if(isset($_GET['precio_min'])) $filters['precio_min'] = floatval($_GET['precio_min']);  // Precio mínimo
        if(isset($_GET['precio_max'])) $filters['precio_max'] = floatval($_GET['precio_max']);  // Precio máximo

        // Crear instancia del modelo Product y obtener productos filtrados
        $prod = new Product($this->dbConn);
        $res = $prod->readAll($filters);
        
        // Devolver resultados en formato JSON
        echo json_encode($res);
    }

    // Crear nuevo producto
    public function create($data){
        // Iniciar sesión (para verificar permisos de admin)
        session_start();

        // Crear instancia del modelo Product
        $prod = new Product($this->dbConn);
        
        // Asignar datos del producto con valores por defecto y sanitización
        $prod->nombre = $data['nombre'] ?? '';                    // Nombre del producto
        $prod->descripcion = $data['descripcion'] ?? '';          // Descripción (puede estar vacía)
        $prod->precio = floatval($data['precio'] ?? 0);           // Convertir a float para decimal
        $prod->stock = intval($data['stock'] ?? 0);               // Convertir a entero
        $prod->categoria = $data['categoria'] ?? '';              // Categoría del producto
        $prod->imagen = $data['imagen'] ?? null;                  // Imagen (opcional, puede ser null)

        // Intentar crear el producto en la base de datos
        if($prod->create()){
            http_response_code(201);  // Created - producto creado exitosamente
            echo json_encode(['message'=>'Producto creado']);
        } else {
            http_response_code(500);  // Internal Server Error
            echo json_encode(['message'=>'Error al crear producto']);
        }
    }

    // Actualizar producto existente
    public function update($id, $data){
        // Iniciar sesión (para verificar permisos de admin)
        session_start();
        
        // Crear instancia del modelo Product
        $prod = new Product($this->dbConn);
        $prod->id = $id;  // Establecer ID del producto a actualizar
        
        // Asignar nuevos datos al producto
        $prod->nombre = $data['nombre'] ?? '';
        $prod->descripcion = $data['descripcion'] ?? '';
        $prod->precio = floatval($data['precio'] ?? 0);
        $prod->stock = intval($data['stock'] ?? 0);
        $prod->categoria = $data['categoria'] ?? '';
        $prod->imagen = $data['imagen'] ?? null;

        // Intentar actualizar el producto
        if($prod->update()){
            echo json_encode(['message'=>'Producto actualizado']);
        } else {
            http_response_code(500);  // Internal Server Error
            echo json_encode(['message'=>'Error al actualizar producto']);
        }
    }

    // Eliminar producto
    public function delete($id){
        // Iniciar sesión (para verificar permisos de admin)
        session_start();
        
        // Crear instancia del modelo Product
        $prod = new Product($this->dbConn);
        
        // Intentar eliminar el producto por ID
        if($prod->delete($id)){
            echo json_encode(['message'=>'Producto eliminado']);
        } else {
            http_response_code(500);  // Internal Server Error
            echo json_encode(['message'=>'Error al eliminar producto']);
        }
    }
}