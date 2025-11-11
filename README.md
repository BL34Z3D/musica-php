# Sistema de Gestión Musical - Music DB2

## 🎵 Descripción
Sistema web completo desarrollado con PHP y MySQL para gestionar una base de datos musical. Implementa arquitectura MVC, operaciones CRUD completas, autenticación de usuarios y un diseño moderno con Bootstrap, SweetAlert2 y animaciones.

## 📋 Requisitos del Sistema
- WAMP/XAMPP/LAMP Server
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache 2.4 o superior
- Navegador web moderno

## 🚀 Instalación

### Paso 1: Configurar la Base de Datos
1. Abrir phpMyAdmin o su cliente MySQL
2. Crear la base de datos `music_db2` (si no existe)
3. Ejecutar el script SQL proporcionado para crear las tablas
4. Ejecutar el script `database/insert_data.sql` para insertar datos de prueba

### Paso 2: Configurar la Aplicación
1. Copiar la carpeta `ApplicationJava` en la ruta de su servidor web
   - WAMP: `c:\wamp64\www\`
   - XAMPP: `c:\xampp\htdocs\`

2. Verificar la configuración de base de datos en `config/database.php`:
   ```php
   private $host = "localhost";
   private $db_name = "music_db2";
   private $username = "root";
   private $password = "";
   ```
   Ajustar según su configuración.

### Paso 3: Acceder a la Aplicación
1. Iniciar el servidor Apache y MySQL
2. Abrir el navegador y acceder a:
   ```
   http://localhost/ApplicationJava
   ```

## 🔐 Credenciales de Acceso

**Usuario Administrador:**
- Email: `admin@musicdb.com`
- Contraseña: `admin123`

## 📁 Estructura del Proyecto

```
ApplicationJava/
├── config/
│   └── database.php          # Configuración de conexión a BD
├── models/                   # Modelos de datos (MVC)
│   ├── Usuario.php
│   ├── Genero.php
│   ├── Interprete.php
│   ├── Album.php
│   ├── Cancion.php
│   ├── Calificacion.php
│   └── Reproduccion.php
├── controllers/              # Controladores (MVC)
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── GeneroController.php
│   ├── InterpreteController.php
│   ├── AlbumController.php
│   ├── CancionController.php
│   ├── UsuarioController.php
│   ├── CalificacionController.php
│   └── ReproduccionController.php
├── views/                    # Vistas (MVC)
│   ├── includes/
│   │   └── sidebar.php       # Menú lateral compartido
│   ├── css/
│   │   └── styles.css        # Estilos personalizados
│   ├── dashboard.php         # Panel principal
│   ├── register.php          # Registro de usuarios
│   ├── generos.php           # CRUD de géneros
│   ├── interpretes.php       # CRUD de intérpretes
│   ├── albumes.php           # CRUD de álbumes
│   ├── canciones.php         # CRUD de canciones
│   ├── usuarios.php          # CRUD de usuarios
│   ├── calificaciones.php    # CRUD de calificaciones
│   └── reproducciones.php    # CRUD de reproducciones
├── database/
│   └── insert_data.sql       # Script de datos de prueba
└── index.php                 # Página de login

```

## ✨ Características

### Funcionalidades Principales
- ✅ **Sistema de Login** con autenticación segura (password hashing)
- ✅ **Dashboard** con estadísticas en tiempo real
- ✅ **CRUD Completo** para todas las entidades:
  - Géneros Musicales
  - Intérpretes (Solistas/Bandas/Dúos)
  - Álbumes
  - Canciones
  - Usuarios
  - Calificaciones
  - Reproducciones

### Características Técnicas
- 🏗️ **Arquitectura MVC** (Modelo-Vista-Controlador)
- 🔒 **Seguridad**: Password hashing con bcrypt, sesiones PHP
- 📱 **Responsive Design** con Bootstrap 5
- 🎨 **Interfaz Moderna**: Gradientes, animaciones, efectos hover
- 🔔 **Notificaciones**: SweetAlert2 para alertas elegantes
- 📊 **DataTables**: Tablas con búsqueda, ordenamiento y paginación
- ⚡ **AJAX**: Operaciones sin recargar página
- 🎭 **Animaciones**: Animate.css para transiciones suaves

### Diseño Visual
- Sidebar lateral con navegación
- Gradientes púrpura/azul
- Iconos Font Awesome
- Cards con sombras y efectos hover
- Modales animados
- Partículas animadas en login
- Formularios estilizados

## 📊 Tablas de la Base de Datos

1. **Generos**: Géneros musicales
2. **Interpretes**: Artistas, bandas, dúos
3. **Albumes**: Álbumes discográficos
4. **Canciones**: Canciones con metadata
5. **Usuarios**: Usuarios del sistema
6. **Calificaciones**: Valoraciones de canciones
7. **Reproducciones**: Historial de reproducción

## 🎯 Uso del Sistema

### Registro de Usuarios
1. Desde la página de login, clic en "Regístrate aquí"
2. Completar el formulario de registro
3. Iniciar sesión con las credenciales creadas

### Gestión de Datos
1. Navegar por el menú lateral
2. Cada sección muestra una tabla con los registros
3. Usar los botones:
   - **Nuevo**: Crear registro
   - **Editar**: Modificar registro existente
   - **Eliminar**: Borrar registro (con confirmación)

### Búsqueda y Filtrado
- Usar el cuadro de búsqueda en cada tabla
- Ordenar por cualquier columna
- Cambiar cantidad de registros por página

## 🔧 Personalización

### Cambiar Colores
Editar variables CSS en `views/css/styles.css`:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
}
```

### Modificar Conexión BD
Editar `config/database.php` con sus credenciales.

## 🐛 Solución de Problemas

### Error de Conexión a BD
- Verificar que MySQL esté iniciado
- Confirmar credenciales en `config/database.php`
- Verificar que existe la base de datos `music_db2`

### Página en Blanco
- Revisar logs de error de PHP
- Verificar permisos de archivos
- Confirmar extensión PDO habilitada en PHP

### Sesión no Funciona
- Verificar que `session_start()` está presente
- Comprobar configuración de sesiones en php.ini

## 📝 Notas Importantes

- La contraseña del usuario se hashea con bcrypt antes de guardar
- Las relaciones entre tablas se manejan con foreign keys
- Se incluyen validaciones tanto en cliente (JavaScript) como servidor (PHP)
- El sistema previene eliminación de registros con dependencias

## 👨‍💻 Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Frameworks CSS**: Bootstrap 5.3
- **Librerías JS**: 
  - jQuery 3.7
  - DataTables 1.13
  - SweetAlert2 11
  - Animate.css 4.1
- **Iconos**: Font Awesome 6.4

## 📧 Soporte

Para reportar problemas o sugerencias, contactar al desarrollador.

---

**Desarrollado con ❤️ para la gestión musical**
