-- ============================================================================
-- BASE DE DATOS - ERP CONSTRUCTORA v1.0
-- Compatible con MySQL 5.7+ y 8.0+
-- ============================================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS erp_constructora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE erp_constructora;

-- ============================================================================
-- TABLA: ROLES
-- ============================================================================
CREATE TABLE IF NOT EXISTS roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar roles por defecto
INSERT INTO roles (nombre, descripcion) VALUES 
    ('Administrador', 'Acceso total al sistema'),
    ('Editor', 'Administración de contenidos'),
    ('Supervisor', 'Visualización y reportes'),
    ('Contador', 'Gestión financiera');

-- ============================================================================
-- TABLA: PERMISOS
-- ============================================================================
CREATE TABLE IF NOT EXISTS permisos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    modulo VARCHAR(50),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: USUARIOS
-- ============================================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_completo VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    foto VARCHAR(255),
    telefono VARCHAR(20),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    ultimo_acceso DATETIME,
    autenticacion_doble TINYINT(1) DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario),
    INDEX idx_email (email),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: CLIENTES
-- ============================================================================
CREATE TABLE IF NOT EXISTS clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ruc VARCHAR(11) UNIQUE NOT NULL,
    razon_social VARCHAR(200) NOT NULL,
    nombre_comercial VARCHAR(200),
    logo VARCHAR(255),
    direccion VARCHAR(300),
    departamento VARCHAR(50),
    provincia VARCHAR(50),
    distrito VARCHAR(50),
    telefono VARCHAR(20),
    email VARCHAR(100),
    persona_contacto VARCHAR(150),
    estado_contribuyente VARCHAR(50),
    condicion_contribuyente VARCHAR(50),
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo ENUM('si', 'no') DEFAULT 'si',
    INDEX idx_ruc (ruc),
    INDEX idx_razon_social (razon_social)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: PROYECTOS
-- ============================================================================
CREATE TABLE IF NOT EXISTS proyectos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_interno VARCHAR(50) NOT NULL UNIQUE,
    nombre_proyecto VARCHAR(250) NOT NULL,
    cui VARCHAR(15),
    cliente_id INT,
    entidad_contratante VARCHAR(200),
    descripcion LONGTEXT,
    fecha_inicio DATE,
    fecha_culminacion DATE,
    monto_contractual DECIMAL(15,2),
    supervisor_id INT,
    estado ENUM('planificacion', 'en_ejecucion', 'pausado', 'completado', 'cancelado') DEFAULT 'planificacion',
    ubicacion VARCHAR(300),
    foto_principal VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (supervisor_id) REFERENCES usuarios(id),
    INDEX idx_codigo (codigo_interno),
    INDEX idx_estado (estado),
    INDEX idx_cliente (cliente_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: COTIZACIONES
-- ============================================================================
CREATE TABLE IF NOT EXISTS cotizaciones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_cotizacion VARCHAR(20) NOT NULL UNIQUE,
    cliente_id INT NOT NULL,
    usuario_id INT NOT NULL,
    descripcion TEXT,
    observaciones TEXT,
    subtotal DECIMAL(15,2) DEFAULT 0,
    igv DECIMAL(15,2) DEFAULT 0,
    total DECIMAL(15,2) DEFAULT 0,
    tasa_igv DECIMAL(5,2) DEFAULT 18,
    vigencia_dias INT DEFAULT 30,
    fecha_vigencia DATE,
    estado ENUM('borrador', 'enviada', 'aceptada', 'rechazada', 'vencida') DEFAULT 'borrador',
    enviado_por_email TINYINT(1) DEFAULT 0,
    fecha_envio DATETIME,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_numero (numero_cotizacion),
    INDEX idx_cliente (cliente_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: DETALLE COTIZACIONES
-- ============================================================================
CREATE TABLE IF NOT EXISTS detalle_cotizaciones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cotizacion_id INT NOT NULL,
    orden INT,
    descripcion TEXT NOT NULL,
    cantidad DECIMAL(15,4) NOT NULL,
    unidad VARCHAR(50),
    precio_unitario DECIMAL(15,2) NOT NULL,
    subtotal DECIMAL(15,2) GENERATED ALWAYS AS (cantidad * precio_unitario) STORED,
    FOREIGN KEY (cotizacion_id) REFERENCES cotizaciones(id) ON DELETE CASCADE,
    INDEX idx_cotizacion (cotizacion_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: MATERIALES
-- ============================================================================
CREATE TABLE IF NOT EXISTS materiales (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(250) NOT NULL,
    unidad VARCHAR(50),
    precio_unitario DECIMAL(15,2),
    proveedor_id INT,
    stock_actual DECIMAL(15,4) DEFAULT 0,
    stock_minimo DECIMAL(15,4) DEFAULT 0,
    ubicacion_almacen VARCHAR(100),
    fecha_ingreso DATE,
    estado ENUM('activo', 'inactivo', 'descontinuado') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proveedor_id) REFERENCES clientes(id),
    INDEX idx_codigo (codigo),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: MOVIMIENTOS MATERIALES (KARDEX)
-- ============================================================================
CREATE TABLE IF NOT EXISTS movimientos_materiales (
    id INT PRIMARY KEY AUTO_INCREMENT,
    material_id INT NOT NULL,
    proyecto_id INT,
    tipo_movimiento ENUM('entrada', 'salida', 'ajuste', 'devolucion') NOT NULL,
    cantidad DECIMAL(15,4) NOT NULL,
    precio_unitario DECIMAL(15,2),
    concepto VARCHAR(200),
    referencia VARCHAR(100),
    usuario_id INT,
    fecha_movimiento DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (material_id) REFERENCES materiales(id) ON DELETE CASCADE,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_material (material_id),
    INDEX idx_proyecto (proyecto_id),
    INDEX idx_fecha (fecha_movimiento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: TRABAJADORES
-- ============================================================================
CREATE TABLE IF NOT EXISTS trabajadores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    dni VARCHAR(8) NOT NULL UNIQUE,
    nombre_completo VARCHAR(150) NOT NULL,
    apellido_paterno VARCHAR(100),
    apellido_materno VARCHAR(100),
    cargo VARCHAR(100),
    especialidad VARCHAR(100),
    jornal_diario DECIMAL(10,2),
    telefono VARCHAR(20),
    email VARCHAR(100),
    estado ENUM('activo', 'inactivo', 'suspendido') DEFAULT 'activo',
    fecha_contratacion DATE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_dni (dni),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: MANO DE OBRA POR PROYECTO
-- ============================================================================
CREATE TABLE IF NOT EXISTS mano_obra (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proyecto_id INT NOT NULL,
    trabajador_id INT NOT NULL,
    fecha DATE NOT NULL,
    horas_normales DECIMAL(10,2) DEFAULT 0,
    horas_extras DECIMAL(10,2) DEFAULT 0,
    bonificaciones DECIMAL(10,2) DEFAULT 0,
    descuentos DECIMAL(10,2) DEFAULT 0,
    total_dia DECIMAL(10,2) GENERATED ALWAYS AS ((horas_normales + horas_extras) * (SELECT jornal_diario FROM trabajadores WHERE id = trabajador_id) / 8 + bonificaciones - descuentos) STORED,
    observaciones TEXT,
    usuario_registra INT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE CASCADE,
    FOREIGN KEY (trabajador_id) REFERENCES trabajadores(id),
    FOREIGN KEY (usuario_registra) REFERENCES usuarios(id),
    UNIQUE KEY uq_proyecto_trabajador_fecha (proyecto_id, trabajador_id, fecha),
    INDEX idx_proyecto (proyecto_id),
    INDEX idx_trabajador (trabajador_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: SUBCONTRATOS
-- ============================================================================
CREATE TABLE IF NOT EXISTS subcontratos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_subcontrato VARCHAR(50) NOT NULL UNIQUE,
    proyecto_id INT NOT NULL,
    empresa_subcontratista_id INT NOT NULL,
    especialidad VARCHAR(100),
    representante_legal VARCHAR(150),
    monto_contratado DECIMAL(15,2),
    monto_ejecutado DECIMAL(15,2) DEFAULT 0,
    fecha_inicio DATE,
    fecha_termino DATE,
    estado ENUM('activo', 'completado', 'cancelado') DEFAULT 'activo',
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE CASCADE,
    FOREIGN KEY (empresa_subcontratista_id) REFERENCES clientes(id),
    INDEX idx_proyecto (proyecto_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: LICITACIONES
-- ============================================================================
CREATE TABLE IF NOT EXISTS licitaciones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_proyecto VARCHAR(250) NOT NULL,
    entidad_convocante VARCHAR(200),
    numero_procedimiento VARCHAR(50),
    tipo_procedimiento VARCHAR(100),
    fecha_presentacion DATE,
    estado ENUM('registrada', 'presentada', 'ganada', 'perdida', 'cancelada') DEFAULT 'registrada',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: CONSORCIOS
-- ============================================================================
CREATE TABLE IF NOT EXISTS consorcios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_consorcio VARCHAR(250) NOT NULL,
    representante_comun_id INT,
    dni_representante VARCHAR(8),
    licitacion_id INT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (licitacion_id) REFERENCES licitaciones(id) ON DELETE CASCADE,
    INDEX idx_licitacion (licitacion_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: INTEGRANTES CONSORCIO
-- ============================================================================
CREATE TABLE IF NOT EXISTS integrantes_consorcio (
    id INT PRIMARY KEY AUTO_INCREMENT,
    consorcio_id INT NOT NULL,
    empresa_id INT NOT NULL,
    porcentaje_participacion DECIMAL(5,2),
    FOREIGN KEY (consorcio_id) REFERENCES consorcios(id) ON DELETE CASCADE,
    FOREIGN KEY (empresa_id) REFERENCES clientes(id),
    UNIQUE KEY uq_consorcio_empresa (consorcio_id, empresa_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: ANEXOS (Documentos de Licitación)
-- ============================================================================
CREATE TABLE IF NOT EXISTS anexos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    licitacion_id INT NOT NULL,
    tipo_anexo VARCHAR(50),
    numero_anexo INT,
    contenido LONGTEXT,
    archivo_path VARCHAR(255),
    estado ENUM('borrador', 'completado', 'enviado') DEFAULT 'borrador',
    fecha_generacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (licitacion_id) REFERENCES licitaciones(id) ON DELETE CASCADE,
    INDEX idx_licitacion (licitacion_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: NOTICIAS / BLOG
-- ============================================================================
CREATE TABLE IF NOT EXISTS noticias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(250) NOT NULL,
    slug VARCHAR(250) UNIQUE,
    contenido LONGTEXT,
    autor_id INT,
    categoria VARCHAR(100),
    imagen_principal VARCHAR(255),
    descripcion_corta VARCHAR(500),
    meta_descripcion VARCHAR(160),
    meta_keywords VARCHAR(255),
    estado ENUM('borrador', 'publicada', 'archivada') DEFAULT 'borrador',
    fecha_publicacion DATETIME,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id),
    INDEX idx_slug (slug),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_publicacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: GALERÍA DE PROYECTOS
-- ============================================================================
CREATE TABLE IF NOT EXISTS galeria_proyectos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proyecto_id INT NOT NULL,
    tipo ENUM('foto', 'video', 'documento') DEFAULT 'foto',
    archivo VARCHAR(255) NOT NULL,
    titulo VARCHAR(200),
    descripcion TEXT,
    orden INT DEFAULT 0,
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE CASCADE,
    INDEX idx_proyecto (proyecto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: CONFIGURACIÓN DEL SITIO
-- ============================================================================
CREATE TABLE IF NOT EXISTS configuracion (
    id INT PRIMARY KEY AUTO_INCREMENT,
    clave VARCHAR(100) NOT NULL UNIQUE,
    valor LONGTEXT,
    tipo VARCHAR(50),
    descripcion TEXT,
    modificable TINYINT(1) DEFAULT 1,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Configuración inicial
INSERT INTO configuracion (clave, valor, tipo, descripcion, modificable) VALUES
    ('nombre_empresa', 'Mi Constructora', 'texto', 'Nombre de la empresa', 1),
    ('telefono', '+51 1 2345678', 'texto', 'Teléfono de contacto', 1),
    ('email_contacto', 'info@constructora.pe', 'email', 'Email de contacto', 1),
    ('direccion', 'Lima, Perú', 'texto', 'Dirección de la empresa', 1),
    ('logo', '/img/logo.png', 'texto', 'Ruta del logo', 0),
    ('igv_porcentaje', '18', 'numero', 'Porcentaje de IGV', 1),
    ('moneda', 'SOL', 'texto', 'Moneda utilizada', 0),
    ('pais', 'PE', 'texto', 'País', 0);

-- ============================================================================
-- TABLA: AUDITORÍA
-- ============================================================================
CREATE TABLE IF NOT EXISTS auditoria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    modulo VARCHAR(100),
    accion VARCHAR(100),
    descripcion TEXT,
    registro_id INT,
    ip VARCHAR(45),
    user_agent TEXT,
    fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario (user_id),
    INDEX idx_modulo (modulo),
    INDEX idx_fecha (fecha_hora)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: LOGS DEL SISTEMA
-- ============================================================================
CREATE TABLE IF NOT EXISTS logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nivel ENUM('DEBUG', 'INFO', 'WARN', 'ERROR', 'CRITICAL') DEFAULT 'INFO',
    mensaje TEXT,
    contexto JSON,
    usuario_id INT,
    fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nivel (nivel),
    INDEX idx_fecha (fecha_hora)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLA: RECUPERACIÓN DE CONTRASEÑA
-- ============================================================================
CREATE TABLE IF NOT EXISTS recuperacion_password (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expira_en DATETIME,
    utilizado TINYINT(1) DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- CREAR ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- ============================================================================
CREATE INDEX idx_proyectos_fecha ON proyectos(fecha_inicio, fecha_culminacion);
CREATE INDEX idx_cotizaciones_cliente_fecha ON cotizaciones(cliente_id, fecha_creacion);
CREATE INDEX idx_mano_obra_proyecto_fecha ON mano_obra(proyecto_id, fecha);
CREATE INDEX idx_materiales_proyecto ON movimientos_materiales(material_id, proyecto_id);

-- ============================================================================
-- INSERTAR USUARIO ADMINISTRADOR POR DEFECTO
-- ============================================================================
-- Username: admin | Password: Admin123456 (cambiar en primer acceso)
INSERT INTO usuarios (nombre_completo, email, usuario, password, rol_id, estado) 
VALUES ('Administrador Sistema', 'admin@constructora.pe', 'admin', '$2y$12$E8vZqZ/u1/f.DUj9lzKJfOX0HJGpyxW3z.Yq.K8x.YjZq.3Xm7uZG', 1, 'activo');
