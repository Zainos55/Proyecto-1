<?php
// AuthController.php - Controlador para manejar autenticación de usuarios
require_once __DIR__ . '/../models/user.php';      // Incluir modelo de usuario
require_once __DIR__ . '/../config/database.php';  // Incluir configuración de BD

class AuthController {
    private $dbConn;  // Conexión a la base de datos

    // Constructor: inicializa la conexión a la base de datos
    public function __construct(){
        $database = new Database();                 // Crear instancia de Database
        $this->dbConn = $database->getConnection(); // Obtener conexión PDO
    }

    // Método para registrar nuevo usuario
    public function register($data){
        $user = new User($this->dbConn);  // Crear instancia del modelo User
        
        // Verificar si el email ya existe en la base de datos
        if($user->findByEmail($data['email'])){
            http_response_code(400);  // Bad Request - email duplicado
            echo json_encode(['message'=>'El correo ya está registrado']);
            return;  // Terminar ejecución si el email existe
        }
        
        // Asignar datos del usuario con sanitización
        $user->nombre = htmlspecialchars($data['nombre']);  // Escapar caracteres HTML para seguridad
        $user->email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);  // Validar formato de email
        $user->password = password_hash($data['password'], PASSWORD_DEFAULT);  // Encriptar contraseña
        $user->role = 'user';  // Asignar rol por defecto (no admin)
        
        // Intentar crear el usuario en la base de datos
        if($user->create()){
            http_response_code(201);  // Created - usuario registrado exitosamente
            echo json_encode(['message'=>'Usuario registrado correctamente']);
        } else {
            http_response_code(500);  // Internal Server Error
            echo json_encode(['message'=>'Error al registrar usuario']);
        }
    }

    // Método para iniciar sesión
    public function login($data){
        $userModel = new User($this->dbConn);  // Crear instancia del modelo User
        
        // Buscar usuario por email
        $found = $userModel->findByEmail($data['email']);
        
        // Verificar si el usuario existe Y la contraseña coincide
        if(!$found || !password_verify($data['password'], $found['password'])){
            http_response_code(401);  // Unauthorized - credenciales incorrectas
            echo json_encode(['message'=>'Credenciales inválidas']);
            return;  // Terminar ejecución si las credenciales son inválidas
        }
        
        // INICIO DE SESIÓN EXITOSO
        session_start();  // Iniciar sesión PHP
        
        // Almacenar datos del usuario en la sesión
        $_SESSION['user_id'] = $found['id'];      // ID para identificar al usuario
        $_SESSION['user_name'] = $found['nombre']; // Nombre para mostrar en UI
        
        // Retornar éxito con datos del usuario (sin password por seguridad)
        echo json_encode([
            'message'=>'Login exitoso', 
            'user'=>[
                'id' => $found['id'],
                'nombre' => $found['nombre'],
                'email' => $found['email'],
                'role' => $found['role']
            ]
        ]);
    }

    // Método para cerrar sesión
    public function logout(){
        session_start();      // Iniciar sesión (para acceder a la sesión actual)
        session_unset();      // Eliminar todas las variables de sesión
        session_destroy();    // Destruir la sesión completamente
        
        // Confirmar cierre de sesión
        echo json_encode(['message'=>'Sesión cerrada']);
    }
}