<?php
session_start();
if(isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music DB - Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-container" style="max-width: 600px;">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-user-plus music-icon"></i>
                <h1 class="login-title">Registro</h1>
                <p class="login-subtitle">Crea tu cuenta en Music DB</p>
            </div>
            <form id="registerForm" class="login-form">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres" required>
                            <label for="nombres"><i class="fas fa-user me-2"></i>Nombres</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" required>
                            <label for="apellidos"><i class="fas fa-user me-2"></i>Apellidos</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                    <label for="email"><i class="fas fa-envelope me-2"></i>Correo Electrónico</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Password" required>
                    <label for="contraseña"><i class="fas fa-lock me-2"></i>Contraseña</label>
                </div>
                
                <div class="form-floating mb-3">
                    <select class="form-control" id="sexo" name="sexo">
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                    <label for="sexo"><i class="fas fa-venus-mars me-2"></i>Sexo</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento">
                    <label for="fechaNacimiento"><i class="fas fa-calendar me-2"></i>Fecha de Nacimiento</label>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="paisNacimiento" name="paisNacimiento" placeholder="País">
                            <label for="paisNacimiento"><i class="fas fa-flag me-2"></i>País Nacimiento</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="paisResidencia" name="paisResidencia" placeholder="País">
                            <label for="paisResidencia"><i class="fas fa-home me-2"></i>País Residencia</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="idioma" name="idioma" placeholder="Idioma">
                    <label for="idioma"><i class="fas fa-language me-2"></i>Idioma</label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-login w-100">
                    <i class="fas fa-user-plus me-2"></i>Registrarse
                </button>
            </form>
            <div class="login-footer">
                <p>¿Ya tienes cuenta? <a href="../index.php" class="register-link">Inicia sesión aquí</a></p>
            </div>
        </div>
        <div class="particles" id="particles"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/register.js"></script>
</body>
</html>
