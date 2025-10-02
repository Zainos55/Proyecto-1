<?php
// User.php - Modelo para operaciones con la tabla 'users'
class User {
    // Conexión a la base de datos
    private $conn;
    
    // Nombre de la tabla (para reutilización y mantenibilidad)
    private $table = "users";
    
    // Propiedades públicas que mapean con las columnas de la tabla
    public $id;        // ID único del usuario (autoincremental)
    public $nombre;    // Nombre completo del usuario
    public $email;     // Email único para login
    public $password;  // Contraseña encriptada (hash)
    public $role;      // Rol del usuario: 'user' o 'admin'

    // Constructor: recibe conexión a la base de datos
    public function __construct($db){
        $this->conn = $db;  // Asignar la conexión PDO
    }

    // Crear nuevo usuario en la base de datos
    public function create(){
        // Consulta INSERT con parámetros nombrados
        $sql = "INSERT INTO {$this->table} (nombre, email, password, role) VALUES (:nombre, :email, :password, :role)";
        
        // Preparar la consulta
        $stmt = $this->conn->prepare($sql);
        
        // Vincular parámetros usando bindParam (alternativa al array en execute)
        $stmt->bindParam(':nombre', $this->nombre);     // Vincular nombre
        $stmt->bindParam(':email', $this->email);       // Vincular email
        $stmt->bindParam(':password', $this->password); // Vincular password (ya encriptado)
        $stmt->bindParam(':role', $this->role);         // Vincular rol
        
        // Ejecutar consulta y retornar resultado (true/false)
        return $stmt->execute();
    }

    // Buscar usuario por email (para login y verificación de duplicados)
    public function findByEmail($email){
        // Consulta SELECT con límite 1 (email es único)
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        
        // Preparar consulta
        $stmt = $this->conn->prepare($sql);
        
        // Ejecutar con el email como parámetro
        $stmt->execute([':email'=>$email]);
        
        // Retornar un solo registro (array asociativo) o false si no existe
        return $stmt->fetch();
    }
}