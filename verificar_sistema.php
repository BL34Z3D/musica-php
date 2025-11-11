<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación del Sistema - Music DB2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .check-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .check-item:last-child {
            border-bottom: none;
        }
        .status-ok {
            color: #28a745;
        }
        .status-error {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="text-white"><i class="fas fa-music me-3"></i>Music DB2</h1>
            <p class="text-white">Verificación del Sistema</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-server me-2"></i>Estado del Servidor</h5>
                    </div>
                    <div class="card-body">
                        <div class="check-item">
                            <i class="fas fa-check-circle status-ok me-2"></i>
                            PHP Version: <strong><?php echo phpversion(); ?></strong>
                        </div>
                        <div class="check-item">
                            <?php
                            $pdo_loaded = extension_loaded('pdo');
                            $icon = $pdo_loaded ? 'check-circle status-ok' : 'times-circle status-error';
                            ?>
                            <i class="fas fa-<?php echo $icon; ?> me-2"></i>
                            PDO Extension: <strong><?php echo $pdo_loaded ? 'Instalada' : 'NO Instalada'; ?></strong>
                        </div>
                        <div class="check-item">
                            <?php
                            $pdo_mysql = extension_loaded('pdo_mysql');
                            $icon = $pdo_mysql ? 'check-circle status-ok' : 'times-circle status-error';
                            ?>
                            <i class="fas fa-<?php echo $icon; ?> me-2"></i>
                            PDO MySQL: <strong><?php echo $pdo_mysql ? 'Instalada' : 'NO Instalada'; ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-database me-2"></i>Conexión a Base de Datos</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            if(file_exists('config/database.php')) {
                                require_once 'config/database.php';
                                $database = new Database();
                                $db = $database->getConnection();
                                
                                if($db) {
                                    echo '<div class="check-item">';
                                    echo '<i class="fas fa-check-circle status-ok me-2"></i>';
                                    echo '<strong>Conexión exitosa a music_db2</strong>';
                                    echo '</div>';
                                    
                                    // Verificar tablas
                                    $tables = ['Generos', 'Interpretes', 'Albumes', 'Canciones', 'Usuarios', 'Calificaciones', 'Reproducciones'];
                                    
                                    foreach($tables as $table) {
                                        try {
                                            $query = "SHOW TABLES LIKE '$table'";
                                            $stmt = $db->prepare($query);
                                            $stmt->execute();
                                            $exists = $stmt->rowCount() > 0;
                                            $icon = $exists ? 'check-circle status-ok' : 'times-circle status-error';
                                            
                                            echo '<div class="check-item">';
                                            echo '<i class="fas fa-' . $icon . ' me-2"></i>';
                                            echo 'Tabla ' . $table . ': <strong>' . ($exists ? 'Existe' : 'NO Existe') . '</strong>';
                                            echo '</div>';
                                        } catch(Exception $e) {
                                            echo '<div class="check-item">';
                                            echo '<i class="fas fa-times-circle status-error me-2"></i>';
                                            echo 'Tabla ' . $table . ': <strong>Error al verificar</strong>';
                                            echo '</div>';
                                        }
                                    }
                                } else {
                                    echo '<div class="check-item">';
                                    echo '<i class="fas fa-times-circle status-error me-2"></i>';
                                    echo '<strong>Error: No se pudo conectar a la base de datos</strong>';
                                    echo '<br><small>Verifica que MySQL esté iniciado y que la base de datos music_db2 exista</small>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<div class="check-item">';
                                echo '<i class="fas fa-times-circle status-error me-2"></i>';
                                echo '<strong>Error: Archivo config/database.php no encontrado</strong>';
                                echo '</div>';
                            }
                        } catch(Exception $e) {
                            echo '<div class="check-item">';
                            echo '<i class="fas fa-times-circle status-error me-2"></i>';
                            echo '<strong>Error: ' . htmlspecialchars($e->getMessage()) . '</strong>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-folder me-2"></i>Estructura de Archivos</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6>Modelos</h6>
                        <?php
                        $models = ['Usuario', 'Genero', 'Interprete', 'Album', 'Cancion', 'Calificacion', 'Reproduccion'];
                        foreach($models as $model) {
                            $exists = file_exists("models/{$model}.php");
                            $icon = $exists ? 'check-circle status-ok' : 'times-circle status-error';
                            echo '<div class="check-item">';
                            echo '<i class="fas fa-' . $icon . ' me-2"></i>';
                            echo $model . '.php';
                            echo '</div>';
                        }
                        ?>
                    </div>
                    <div class="col-md-4">
                        <h6>Controladores</h6>
                        <?php
                        $controllers = ['Auth', 'Dashboard', 'Genero', 'Interprete', 'Album', 'Cancion', 'Usuario', 'Calificacion', 'Reproduccion'];
                        foreach($controllers as $controller) {
                            $exists = file_exists("controllers/{$controller}Controller.php");
                            $icon = $exists ? 'check-circle status-ok' : 'times-circle status-error';
                            echo '<div class="check-item">';
                            echo '<i class="fas fa-' . $icon . ' me-2"></i>';
                            echo $controller . 'Controller.php';
                            echo '</div>';
                        }
                        ?>
                    </div>
                    <div class="col-md-4">
                        <h6>Vistas</h6>
                        <?php
                        $views = ['dashboard', 'register', 'generos', 'interpretes', 'albumes', 'canciones', 'usuarios', 'calificaciones', 'reproducciones'];
                        foreach($views as $view) {
                            $exists = file_exists("views/{$view}.php");
                            $icon = $exists ? 'check-circle status-ok' : 'times-circle status-error';
                            echo '<div class="check-item">';
                            echo '<i class="fas fa-' . $icon . ' me-2"></i>';
                            echo $view . '.php';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-light btn-lg">
                <i class="fas fa-sign-in-alt me-2"></i>Ir al Login
            </a>
            <a href="generate_hash.php" class="btn btn-outline-light btn-lg ms-2">
                <i class="fas fa-key me-2"></i>Generador de Hash
            </a>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información del Sistema</h5>
            </div>
            <div class="card-body">
                <p><strong>Versión:</strong> 1.0.0</p>
                <p><strong>Arquitectura:</strong> MVC (Modelo-Vista-Controlador)</p>
                <p><strong>Base de Datos:</strong> MySQL - music_db2</p>
                <p><strong>Framework Frontend:</strong> Bootstrap 5.3</p>
                <p><strong>Librerías JS:</strong> jQuery, DataTables, SweetAlert2, Animate.css</p>
                <p class="mb-0"><strong>Usuario de Prueba:</strong> admin@musicdb.com / admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
