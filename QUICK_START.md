# 🚀 GUÍA RÁPIDA DE INICIO

## Primeros 5 pasos para tener el ERP funcionando

### 1️⃣ Subir a hosting
```bash
# Opción A: FTP
- Descargar la carpeta
- Conectar via FTP
- Subir todo a la carpeta raíz (public_html o www)

# Opción B: Git
git clone https://github.com/tucuenta/constructora-erp.git
cd constructora-erp
```

### 2️⃣ Abrir instalador
```
Ir a: http://tudominio.com/constructora-erp/public/install.php
```

### 3️⃣ Seguir pasos de instalación
1. Verificar requisitos ✓
2. Ingresar datos de base de datos
   - Host: `localhost` (o tu servidor BD)
   - Usuario: `root` (o el tuyo)
   - Contraseña: (si la tienes)
   - Base de datos: `erp_constructora`
3. Crear tablas automáticamente
4. Guardar configuración

### 4️⃣ Login
```
Usuario: admin
Contraseña: Admin123456
```

### 5️⃣ Cambiar contraseña
- Perfil > Cambiar Contraseña
- ¡Importante! Hacerlo en el primer acceso

---

## 📊 Comenzar a usar

### Crear primer cliente
1. Ir a **Clientes**
2. Click en **Nuevo Cliente**
3. Ingresar RUC (se completa automático)
4. Guardar

### Crear primer proyecto
1. Ir a **Proyectos**
2. Click en **Nuevo Proyecto**
3. Llenar formulario
4. Guardar

### Crear primera cotización
1. Ir a **Cotizaciones**
2. Click en **Nueva Cotización**
3. Seleccionar cliente
4. Agregar partidas
5. Generar PDF o enviar por email

---

## ⚙️ Configuración importante

### Cambiar logo
- Admin > Configuración > Logo
- Subir imagen (PNG/JPG)

### Cambiar nombre empresa
- Admin > Configuración > Nombre Empresa

### Configurar email
- Admin > Configuración > Email
- Ingresar SMTP credentials

### Integración SUNAT (opcional)
- Admin > Configuración > API SUNAT
- Ingresar API Key
- (Si no tienes, consulta se completa manualmente)

---

## 🆘 Problemas comunes

### Error "Conexión rechazada"
```
Solución: Verificar host/usuario/contraseña de BD
```

### Error "Carpeta sin permisos"
```
Solución: Via FTP, dar permisos 755 a carpetas:
- storage/logs
- storage/uploads
- storage/backups
```

### Página en blanco
```
Solución: 
1. Revisar logs: storage/logs/php_errors.log
2. Activar DEBUG: config/config.php (APP_DEBUG = true)
```

### Instalador no carga
```
Solución:
1. Verificar que install.php esté en public/
2. Acceder a: tudominio.com/constructora-erp/public/install.php
3. Si existe .installed, eliminar y reintentar
```

---

## 📚 Próximos pasos

### Usuarios
- Crear usuarios para tu equipo
- Asignar roles (Admin/Editor/Supervisor)

### Plantillas
- Customizar plantillas en app/views/
- Modificar colores en public/css/style.css

### Configuración avanzada
- Revisar config/config.php
- Ajustar variables según tu hosting

### Respaldos
- Descargar backup automático via Admin
- Guardar en lugar seguro

---

## 💬 Tips útiles

**Dashboard**: Muestra indicadores en tiempo real
**Búsqueda**: Todas las listas tienen búsqueda integrada
**Exportar**: Todos los reportes se pueden exportar a PDF/Excel
**Auditoría**: Revisar Admin > Auditoría para ver quién hizo qué
**Permisos**: Personalizar permisos por rol en Admin

---

## ✨ Características destacadas

✅ Sin requiere hosting especializado
✅ Funciona en hosting compartido
✅ No requiere conocimientos técnicos
✅ Interfaz intuitiva en español
✅ Datos siempre encriptados
✅ Compatible con cualquier navegador

---

## 📞 ¿Necesitas ayuda?

- 📧 Email: soporte@constructora.pe
- 📚 Documentación: README.md
- 🐛 Reportar bugs: issues@constructora.pe
- 💬 Chat: WhatsApp +51 1 2345678

---

**¡Bienvenido a ERP Constructora!** 🎉
Versión 1.0.0 - Última actualización: Julio 2024
