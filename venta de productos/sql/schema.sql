
-- BASE DE DATOS: SISTEMA DE VENTAS - TIENDA ONLINE

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS tienda;
-- Seleccionar la base de datos para uso posterior
USE tienda;

-- TABLA: USUARIOS DEL SISTEMA
CREATE TABLE IF NOT EXISTS users (
  -- Identificador único autoincremental para cada usuario
  id INT AUTO_INCREMENT PRIMARY KEY,
  
  -- Nombre completo del usuario (máximo 100 caracteres)
  nombre VARCHAR(100) NOT NULL,
  
  -- Email único del usuario (máximo 150 caracteres)
  -- Se usa para login y comunicación
  email VARCHAR(150) NOT NULL UNIQUE,
  
  -- Contraseña encriptada (hash) para seguridad
  -- VARCHAR(255) para almacenar hashes seguros como bcrypt
  password VARCHAR(255) NOT NULL,
  
  -- Rol del usuario en el sistema:
  -- 'user' -> Cliente normal que puede comprar
  -- 'admin' -> Administrador con permisos completos
  role ENUM('user','admin') DEFAULT 'user',
  
  -- Fecha y hora automática de cuando se creó el registro
  -- Útil para auditoría y análisis de usuarios nuevos
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- TABLA: CATÁLOGO DE PRODUCTOS

CREATE TABLE IF NOT EXISTS products (
  -- Identificador único autoincremental para cada producto
  id INT AUTO_INCREMENT PRIMARY KEY,
  
  -- Nombre del producto (máximo 150 caracteres)
  nombre VARCHAR(150) NOT NULL,
  
  -- Descripción detallada del producto
  -- TEXT permite descripciones largas ilimitadas
  descripcion TEXT,
  
  -- Precio del producto con 2 decimales
  -- DECIMAL(10,2) = máximo 10 dígitos, 2 decimales
  -- Ejemplo: 99999999.99
  precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  
  -- Cantidad disponible en inventario
  -- Se actualiza con cada venta/compra
  stock INT NOT NULL DEFAULT 0,
  
  -- Categoría para organizar productos
  -- Ejemplo: 'Electrónicos', 'Ropa', 'Hogar'
  categoria VARCHAR(100),
  
  -- Ruta o URL de la imagen del producto
  -- Almacena el nombre del archivo o enlace a la imagen
  imagen VARCHAR(255),
  
  -- Fecha de creación del producto (automática)
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  -- Fecha de última actualización del producto
  -- NULL inicialmente, se actualiza automáticamente al modificar
  -- Útil para saber cuándo fue la última modificación
  updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);
