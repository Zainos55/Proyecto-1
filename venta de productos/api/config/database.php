<?php
// Database.php - Clase para gestión de conexión a base de datos
class Database {
    // Configuración privada de conexión a la base de datos
    private $host = "localhost";       // Servidor de base de datos
    private $db_name = "tienda";       // Nombre de la BD (debe coincidir con schema.sql)
    private $username = "root";        // Usuario de MySQL (root por defecto en desarrollo)
    private $password = "";            // Contraseña de MySQL (vacía por defecto en XAMPP/WAMP)
    public $conn;                      // Conexión pública para ser usada en otros archivos

    // Método para obtener conexión a la base de datos
    public function getConnection(){
        // Inicializar la conexión como nula
        $this->conn = null;
        
        try {
            // Crear Data Source Name (DSN) para conexión PDO
            // Incluye: servidor, nombre BD y charset utf8mb4 para soportar emojis y caracteres especiales
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            
            // Opciones de configuración PDO
            $options = [
                // Lanzar excepciones en errores (mejor que silenciosos)
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // Retornar resultados como array asociativo (['campo'=>'valor'])
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            
            // Crear nueva instancia de PDO (PHP Data Objects)
            // PDO es más seguro y moderno que mysqli/mysql
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $e){
            // Capturar y mostrar error de conexión en formato JSON
            // Útil para APIs REST que esperan respuestas JSON
            echo json_encode(["error"=>"DB Connection error: ".$e->getMessage()]);
            exit; // Detener ejecución si hay error de conexión
        }
        
        // Retornar la conexión establecida
        return $this->conn;
    }
}