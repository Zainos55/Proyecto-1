<?php
// Product.php - Modelo para operaciones con la tabla 'products'
class Product {
    // Conexión a la base de datos
    private $conn;
    
    // Propiedades públicas que mapean con las columnas de la tabla
    public $id;           // ID único del producto
    public $nombre;       // Nombre del producto
    public $descripcion;  // Descripción detallada
    public $precio;       // Precio decimal
    public $stock;        // Cantidad en inventario
    public $categoria;    // Categoría del producto
    public $imagen;       // Ruta/URL de la imagen (opcional)

    // Constructor: recibe conexión a la base de datos
    public function __construct($db){
        $this->conn = $db;  // Asignar la conexión PDO
    }

    // Crear nuevo producto en la base de datos
    public function create(){
        // Preparar consulta INSERT con parámetros nombrados para seguridad
        $stmt = $this->conn->prepare("INSERT INTO products(nombre, descripcion, precio, stock, categoria, imagen) VALUES(:nombre, :descripcion, :precio, :stock, :categoria, :imagen)");
        
        // Ejecutar consulta con los valores de las propiedades
        return $stmt->execute([
            ':nombre' => $this->nombre,
            ':descripcion' => $this->descripcion,
            ':precio' => $this->precio,
            ':stock' => $this->stock,
            ':categoria' => $this->categoria,
            ':imagen' => $this->imagen
        ]);
        // Retorna true en éxito, false en error
    }

    // Leer todos los productos con sistema de filtros opcionales
    public function readAll($filters = []){
        // Consulta base con WHERE 1=1 para facilitar agregar condiciones
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];  // Array para almacenar parámetros de los filtros

        // Filtro por búsqueda de texto (nombre o descripción)
        if(!empty($filters['q'])){
            $sql .= " AND (nombre LIKE :q OR descripcion LIKE :q)";
            $params[':q'] = "%".$filters['q']."%";  // % para búsqueda parcial
        }

        // Filtro por categoría exacta
        if(!empty($filters['categoria'])){
            $sql .= " AND categoria = :categoria";
            $params[':categoria'] = $filters['categoria'];
        }

        // Filtro por precio mínimo
        if(isset($filters['precio_min'])){
            $sql .= " AND precio >= :precio_min";
            $params[':precio_min'] = $filters['precio_min'];
        }

        // Filtro por precio máximo
        if(isset($filters['precio_max'])){
            $sql .= " AND precio <= :precio_max";
            $params[':precio_max'] = $filters['precio_max'];
        }

        // Preparar y ejecutar consulta con filtros dinámicos
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        // Retornar todos los resultados como array asociativo
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar producto existente
    public function update(){
        // Preparar consulta UPDATE para modificar todos los campos
        $stmt = $this->conn->prepare("UPDATE products SET nombre=:nombre, descripcion=:descripcion, precio=:precio, stock=:stock, categoria=:categoria, imagen=:imagen WHERE id=:id");
        
        // Ejecutar con todos los parámetros incluyendo el ID
        return $stmt->execute([
            ':nombre' => $this->nombre,
            ':descripcion' => $this->descripcion,
            ':precio' => $this->precio,
            ':stock' => $this->stock,
            ':categoria' => $this->categoria,
            ':imagen' => $this->imagen,
            ':id' => $this->id  // ID para identificar qué producto actualizar
        ]);
    }

    // Eliminar producto por ID
    public function delete($id){
        // Preparar consulta DELETE simple
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id=:id");
        
        // Ejecutar con el ID como parámetro
        return $stmt->execute([':id'=>$id]);
    }
}