-- Usar la bd_crud
USE bd_crud;

-- Crear todas las tablas normalizadas
CREATE TABLE t_usuarios (
  IdUsuario INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  Usuario VARCHAR(50),
  Clave VARCHAR(50)
);

INSERT INTO t_usuarios (Usuario, Clave)
VALUES 
  ('Carlos Chávez', '11042006'),
  ('Angie Pineda', '19042006');
  
  CREATE TABLE t_pedidos (
  id_pedido INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  nombre_cliente VARCHAR(100),
  telefono VARCHAR(20),
  direccion_entrega VARCHAR(150),
  producto VARCHAR(100),
  cantidad INT,
  metodo_pago VARCHAR(50),
  fecha_pedido DATE,
  hora_entrega TIME,
  estado VARCHAR(50),
  empleado VARCHAR(100),
  comentarios VARCHAR(200)
);

  CREATE TABLE t_clientes (
  id_cliente INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  nombre_cliente VARCHAR(100) NOT NULL,
  apellido_cliente VARCHAR(100),
  telefono VARCHAR(20),
  correo_electronico VARCHAR(100),
  direccion VARCHAR(150),
  ciudad VARCHAR(50),
  departamento VARCHAR(50),
  fecha_registro DATE,
);

CREATE TABLE t_productos (
  id_producto INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  nombre_producto VARCHAR(100) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(6,2) NOT NULL,
  unidad_medida VARCHAR(20),
  categoria VARCHAR(50),
  fecha_creacion DATE,
  estado_producto ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
  stock_minimo INT,
  id_proveedor INT
);

CREATE TABLE t_proveedores (
  id_proveedor INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  nombre_proveedor VARCHAR(100) NOT NULL,
  contacto VARCHAR(100),
  telefono VARCHAR(20),
  correo_electronico VARCHAR(100),
  direccion VARCHAR(150),
  ciudad VARCHAR(50),
  departamento VARCHAR(50),
  fecha_registro DATE,
  estado_proveedor ENUM('Activo', 'Inactivo') DEFAULT 'Activo'
);

CREATE TABLE t_empleados (
  id_empleado INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  nombre_empleado VARCHAR(100) NOT NULL,
  apellido_empleado VARCHAR(100),
  cargo VARCHAR(50),
  telefono VARCHAR(20),
  correo_electronico VARCHAR(100),
  direccion VARCHAR(150),
  fecha_contratacion DATE,
  salario DECIMAL(8,2),
  estado_empleado ENUM('Activo', 'Inactivo') DEFAULT 'Activo'
);

CREATE TABLE t_inventario (
  id_inventario INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  id_producto INT NOT NULL,
  cantidad_actual INT NOT NULL,
  fecha_actualizacion DATE,
  ubicacion VARCHAR(100),
  estado_inventario ENUM('Disponible', 'Agotado', 'En revisión') DEFAULT 'Disponible',
  FOREIGN KEY (id_producto) REFERENCES t_productos(id_producto)
);

CREATE TABLE t_metodos_pago (
  id_metodo INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
  metodo VARCHAR(50) NOT NULL,
  descripcion TEXT,
  estado_metodo ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
  fecha_creacion DATE,
  tipo_metodo ENUM('Efectivo', 'Tarjeta', 'Transferencia', 'Otro') DEFAULT 'Efectivo'
);

-- Consultas 
SELECT * FROM t_usuarios;
SELECT * FROM t_pedidos;

SELECT * FROM t_clientes;
SELECT * FROM t_productos;
SELECT * FROM t_proveedores;
SELECT * FROM t_empleados;
SELECT * FROM t_inventario;
SELECT * FROM t_metodos_pago;

-- Ver todas las tablas de la bd
SHOW TABLES FROM bd_crud;

-- Eliminar registros duplicados
DELETE FROM t_usuarios
WHERE IdUsuario NOT IN (1, 2, 3);


