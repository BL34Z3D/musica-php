<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Hash - Music DB2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-key me-2"></i>Generador de Hash para Contraseñas</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Ingresa la contraseña:</label>
                                <input type="text" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="generate" class="btn btn-primary w-100">Generar Hash</button>
                        </form>
                        
                        <?php
                        if(isset($_POST['generate'])) {
                            $password = $_POST['password'];
                            $hash = password_hash($password, PASSWORD_BCRYPT);
                            
                            echo '<div class="mt-4 alert alert-success">';
                            echo '<h5>Hash Generado:</h5>';
                            echo '<code style="word-break: break-all; font-size: 12px;">' . $hash . '</code>';
                            echo '<hr>';
                            echo '<p class="mb-0"><strong>Contraseña original:</strong> ' . htmlspecialchars($password) . '</p>';
                            echo '</div>';
                            
                            echo '<div class="alert alert-info">';
                            echo '<h6>SQL para actualizar usuario:</h6>';
                            echo '<pre style="font-size: 11px;">UPDATE Usuarios SET contraseña = \'' . $hash . '\' WHERE email = \'tu-email@ejemplo.com\';</pre>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
