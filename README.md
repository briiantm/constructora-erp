# ERP CONSTRUCTORA v1.0
**Sistema de Gestión Empresarial para Empresas Constructoras**

## 📋 Descripción

ERP Constructora es una plataforma web profesional diseñada específicamente para la administración integral de empresas constructoras, consultorías e ingenierías. Permite gestionar proyectos, cotizaciones, clientes, inventarios, mano de obra, licitaciones y control financiero en tiempo real.

## ⚙️ Características Principales

### 🎯 Módulos del Sistema

- **Dashboard Ejecutivo**: Indicadores en tiempo real, gráficos y estadísticas
- **Gestión de Cotizaciones**: Crear, editar y enviar cotizaciones profesionales
- **Gestión de Clientes**: Registro con consulta automática de RUC (SUNAT)
- **Gestión de Proyectos**: Control completo de obras y proyectos
- **Inventario de Materiales**: Kardex, entradas/salidas, stock mínimo
- **Control de Mano de Obra**: Registro de trabajadores y horas
- **Subcontratos**: Gestión de contratistas y montos
- **Licitaciones**: Módulo especializado para procesos públicos
- **Generador de Anexos**: Automatización de documentos legales
- **Auditoría**: Registro completo de actividades del sistema

### 🔒 Características de Seguridad

- ✅ Autenticación con usuario/contraseña (BCRYPT)
- ✅ Sistema de roles y permisos
- ✅ Protección contra SQL Injection (Prepared Statements)
- ✅ Protección XSS (Escapado HTML)
- ✅ Token CSRF en formularios
- ✅ Sesiones seguras
- ✅ Registro de auditoría completo
- ✅ Recuperación segura de contraseña

## 📦 Requisitos del Sistema

### Servidor
- **PHP**: 8.0 o superior
- **MySQL**: 5.7 o superior / MariaDB 10.3+
- **Apache** con mod_rewrite (o Nginx)

### Extensiones PHP requeridas
- PDO MySQL
- cURL (para integración SUNAT)
- GD (para manipulación de imágenes)
- OpenSSL (para seguridad)

### Permisos de carpetas
- `/storage/logs` - Lectura/Escritura
- `/storage/uploads` - Lectura/Escritura
- `/storage/backups` - Lectura/Escritura

## 🚀 Instalación

### 1. Descargar/Clonar el proyecto
```bash
git clone https://github.com/tunombre/constructora-erp.git
cd constructora-erp
```

### 2. Subir a hosting
- Comprimir la carpeta y subir via FTP
- O usar Git en el servidor

### 3. Ejecutar instalador
1. Abrir en navegador: `http://tudominio.com/constructora-erp/public/install.php`
2. Seguir el asistente de instalación
3. Proporcionar credenciales de base de datos

### 4. Credenciales por defecto
```
Usuario: admin
Contraseña: Admin123456
```
⚠️ **Cambiar contraseña en el primer acceso**

## 📝 Estructura del Proyecto

```
constructora-erp/
├── app/
│   ├── controllers/      # Controladores MVC
│   ├── models/           # Modelos de datos
│   ├── views/            # Plantillas HTML
│   │   ├── auth/         # Vistas de autenticación
│   │   ├── dashboard/    # Dashboard principal
│   │   ├── cotizaciones/ # Módulo cotizaciones
│   │   ├── clientes/     # Módulo clientes
│   │   ├── proyectos/    # Módulo proyectos
│   │   ├── materiales/   # Módulo inventario
│   │   ├── licitaciones/ # Módulo licitaciones
│   │   └── layouts/      # Plantillas base
│   ├── middleware/       # Middleware de seguridad
│   └── Database.php      # Clase de conexión PDO
├── config/
│   ├── config.php        # Configuración principal
│   ├── helpers.php       # Funciones globales
│   ├── database.sql      # Script de BD
│   └── .env              # Variables de entorno
├── public/
│   ├── index.php         # Punto de entrada
│   ├── install.php       # Instalador
│   ├── css/              # Estilos CSS
│   ├── js/               # JavaScript
│   └── img/              # Imágenes
├── storage/
│   ├── logs/             # Logs de la aplicación
│   ├── uploads/          # Archivos subidos
│   └── backups/          # Copias de seguridad
├── docs/                 # Documentación
└── README.md            # Este archivo
```

## 🔧 Configuración

### Variables de Entorno (.env)

```php
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=erp_constructora

APP_ENV=production
BASE_URL=http://tudominio.com/constructora-erp/public/

// API SUNAT (opcional)
SUNAT_API_KEY=tu_api_key

// Correo
MAIL_HOST=smtp.gmail.com
MAIL_USER=tu_email@gmail.com
MAIL_PASS=tu_contraseña
```

## 💡 Uso del Sistema

### Dashboard
- Vista de indicadores en tiempo real
- Gráficos de proyectos y costos
- Alertas de materiales con stock bajo
- Registro de actividad reciente

### Cotizaciones
1. **Crear nueva**: Click en "Nueva Cotización"
2. **Seleccionar cliente**: Elegir de lista o crear nuevo
3. **Agregar partidas**: Descripción, cantidad, precio unitario
4. **Generar PDF**: Descargar o enviar por email
5. **Cambiar estado**: Borrador → Enviada → Aceptada

### Clientes
- **Consulta SUNAT**: Al ingresar RUC, se obtienen datos automáticamente
- **Fallback manual**: Si la API no responde, ingreso manual
- **Historial**: Ver todos los proyectos del cliente

### Proyectos
- Crear proyecto vinculado a cliente
- Seguimiento de costos (contratado vs ejecutado)
- Gestión de materiales, mano de obra y subcontratos
- Indicadores financieros en tiempo real

### Licitaciones
- Registro de procesos de selección
- Gestión de consorcios
- Generador automático de anexos (10 anexos)
- Exportar como ZIP o individual

## 🔌 Integración SUNAT

El sistema está preparado para consultar información de RUC via API SUNAT.

### APIs disponibles
1. **API Oficial SUNAT** (recomendado)
   - Requiere: Certificado digital y credenciales

2. **APIs de terceros**
   - apidni.com
   - ruc.pe
   - consulta-ruc.com

### Configurar API

```php
// En config/.env
SUNAT_API_KEY=tu_api_key
```

### Datos obtenidos
- Razón social
- Dirección fiscal
- Departamento, provincia, distrito
- Estado y condición del contribuyente

## 📊 Reportes y Exportación

### Reportes disponibles
- Cotizaciones por período
- Ejecución de proyectos
- Comparativo presupuesto vs real
- Mano de obra por especialidad
- Análisis de costos
- Curva S (avance físico)

### Formatos de exportación
- PDF
- Excel
- Word
- CSV

## 🛡️ Respaldo y Recuperación

### Copias automáticas
El sistema genera copias de seguridad automáticas cada 24 horas en `/storage/backups/`

### Restaurar backup
```bash
# Restaurar desde terminal MySQL
mysql -u usuario -p base_datos < backup_fecha.sql

# O via panel de administración
Admin > Herramientas > Restaurar backup
```

## 👥 Gestión de Usuarios

### Roles disponibles
- **Administrador**: Acceso total
- **Editor**: Gestión de contenidos
- **Supervisor**: Visualización y reportes
- **Contador**: Gestión financiera

### Crear usuario
Admin > Usuarios > Nuevo Usuario

### Permisos
- Por módulo
- Por acción (crear, editar, eliminar, ver)
- Personalizables por rol

## 📱 Compatibilidad

- ✅ Responsive Design
- ✅ Compatible con iOS y Android
- ✅ Funciona en hosting compartido
- ✅ Compatible con VPS y servidores dedicados
- ✅ SEO optimizado

## 🚀 Mejoras Futuras

- [ ] Facturación electrónica (UBL)
- [ ] Valorizaciones automáticas
- [ ] Fórmulas polinómicas
- [ ] Cuaderno de obra digital
- [ ] Control de equipos
- [ ] App móvil nativa
- [ ] Integración con contabilidad
- [ ] Análisis predictivo IA

## 📞 Soporte

- 📧 Email: soporte@constructora.pe
- 📱 WhatsApp: +51 1 2345678
- 🌐 Web: https://www.constructora.pe

## 📄 Licencia

© 2024 ERP Constructora. Todos los derechos reservados.

## ⚖️ Términos de Uso

Este software está destinado únicamente para uso empresarial autorizado. Queda prohibida la modificación no autorizada, venta o distribución sin consentimiento del propietario.

## 🤝 Contribuciones

Para reportar bugs o sugerir mejoras, contactar a desarrollo@constructora.pe

---

**Última actualización**: Julio 2024  
**Versión**: 1.0.0  
**Desarrollado con**: PHP 8+, MySQL, Bootstrap 5
