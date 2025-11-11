<?php
// Activar visualización de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test PHP - Music DB2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .info {
            background: #e7f3ff;
            padding: 15px;
            border-left: 4px solid #2196F3;
            margin: 10px 0;
        }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Diagnóstico del Sistema - Music DB2</h1>
        
        <h2>1. Información de PHP</h2>
        <div class="info">
            <strong>Versión de PHP:</strong> <?php echo phpversion(); ?><br>
            <strong>Sistema Operativo:</strong> <?php echo PHP_OS; ?><br>
            <strong>Servidor:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
        </div>
        
        <h2>2. Extensiones Requeridas</h2>
        <?php
        $extensiones = ['pdo', 'pdo_mysql', 'mysqli', 'mbstring', 'json'];
        foreach($extensiones as $ext) {
            $loaded = extension_loaded($ext);
            echo '<p>';
            echo $loaded ? '<span class="success">✓</span>' : '<span class="error">✗</span>';
            echo " Extensión <strong>{$ext}</strong>: ";
            echo $loaded ? '<span class="success">Cargada</span>' : '<span class="error">NO Cargada</span>';
            echo '</p>';
        }
        ?>
        
        <h2>3. Configuración de PHP</h2>
        <div class="info">
            <strong>display_errors:</strong> <?php echo ini_get('display_errors') ? 'ON' : 'OFF'; ?><br>
            <strong>error_reporting:</strong> <?php echo error_reporting(); ?><br>
            <strong>max_execution_time:</strong> <?php echo ini_get('max_execution_time'); ?> segundos<br>
            <strong>memory_limit:</strong> <?php echo ini_get('memory_limit'); ?>
        </div>
        
        <h2>4. Prueba de Conexión a Base de Datos</h2>
        <?php
        try {
            if(file_exists('config/database.php')) {
                echo '<p class="success">✓ Archivo config/database.php encontrado</p>';
                
                require_once 'config/database.php';
                $database = new Database();
                $db = $database->getConnection();
                
                if($db) {
                    echo '<p class="success">✓ Conexión exitosa a la base de datos music_db2</p>';
                    
                    // Verificar tablas
                    echo '<h3>Tablas en la base de datos:</h3>';
                    $tables = ['Generos', 'Interpretes', 'Albumes', 'Canciones', 'Usuarios', 'Calificaciones', 'Reproducciones'];
                    
                    foreach($tables as $table) {
                        try {
                            $query = "SHOW TABLES LIKE '$table'";
                            $stmt = $db->prepare($query);
                            $stmt->execute();
                            $exists = $stmt->rowCount() > 0;
                            
                            echo '<p>';
                            echo $exists ? '<span class="success">✓</span>' : '<span class="error">✗</span>';
                            echo " Tabla <strong>{$table}</strong>: ";
                            echo $exists ? '<span class="success">Existe</span>' : '<span class="error">NO Existe</span>';
                            echo '</p>';
                        } catch(Exception $e) {
                            echo '<p class="error">✗ Error al verificar tabla ' . $table . ': ' . $e->getMessage() . '</p>';
                        }
                    }
                    
                } else {
                    echo '<p class="error">✗ No se pudo conectar a la base de datos</p>';
                    echo '<div class="info">';
                    echo '<strong>Posibles causas:</strong><br>';
                    echo '1. MySQL no está iniciado en WAMP<br>';
                    echo '2. La base de datos music_db2 no existe<br>';
                    echo '3. Las credenciales en config/database.php son incorrectas';
                    echo '</div>';
                }
            } else {
                echo '<p class="error">✗ Archivo config/database.php NO encontrado</p>';
            }
        } catch(Exception $e) {
            echo '<p class="error">✗ Error: ' . $e->getMessage() . '</p>';
            echo '<pre>' . $e->getTraceAsString() . '</pre>';
        }
        ?>
        
        <h2>5. Estructura de Archivos</h2>
        <?php
        $archivos_criticos = [
            'config/database.php',
            'models/Usuario.php',
            'models/Genero.php',
            'controllers/AuthController.php',
            'controllers/DashboardController.php',
            'views/dashboard.php',
            'views/includes/sidebar.php'
        ];
        
        foreach($archivos_criticos as $archivo) {
            $exists = file_exists($archivo);
            echo '<p>';
            echo $exists ? '<span class="success">✓</span>' : '<span class="error">✗</span>';
            echo " <strong>{$archivo}</strong>: ";
            echo $exists ? '<span class="success">Existe</span>' : '<span class="error">NO Existe</span>';
            echo '</p>';
        }
        ?>
        
        <h2>6. Variables de Sesión</h2>
        <?php
        echo '<p>Estado de sesión: ' . (session_status() === PHP_SESSION_ACTIVE ? '<span class="success">Activa</span>' : '<span class="error">Inactiva</span>') . '</p>';
        if(session_status() === PHP_SESSION_ACTIVE) {
            if(isset($_SESSION['usuario_id'])) {
                echo '<p class="success">✓ Sesión de usuario activa</p>';
                echo '<p>Usuario ID: ' . $_SESSION['usuario_id'] . '</p>';
                echo '<p>Nombre: ' . $_SESSION['usuario_nombre'] . '</p>';
            } else {
                echo '<p class="info">ℹ No hay sesión de usuario iniciada</p>';
            }
        }
        ?>
        
        <h2>7. Acciones Recomendadas</h2>
        <div class="info">
            <p><strong>Si TODO está en verde (✓):</strong></p>
            <ul>
                <li>Ir a <a href="index.php">Login</a></li>
                <li>Usar credenciales: admin@musicdb.com / admin123</li>
            </ul>
            
            <p><strong>Si hay errores (✗):</strong></p>
            <ul>
                <li>Verificar que WAMP esté iniciado (ícono verde)</li>
                <li>Crear la base de datos music_db2 en phpMyAdmin</li>
                <li>Ejecutar el script SQL para crear las tablas</li>
                <li>Insertar el usuario administrador</li>
            </ul>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="background: #667eea; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; display: inline-block;">
                Ir al Login →
            </a>
        </div>
    </div>
</body>
</html>
