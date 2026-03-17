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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <style>
        :root {
            --primary-color: #00d4ff;
            --secondary-color: #ff006e;
            --tertiary-color: #8338ec;
            --dark-bg: #0f0f1e;
            --card-bg: #1a1a2e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0f0f1e 0%, #1a1a2e 50%, #151529 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #e0e0e0;
            padding: 20px;
        }

        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .particle {
            position: absolute;
            background: radial-gradient(circle, #8338ec, rgba(131, 56, 236, 0));
            border-radius: 50%;
            animation: float 25s infinite;
            box-shadow: 0 0 15px rgba(131, 56, 236, 0.6);
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0) translateX(0) scale(1); 
                opacity: 0; 
            }
            10% { opacity: 0.8; }
            90% { opacity: 0.8; }
            100% { 
                transform: translateY(-100vh) translateX(-100px) scale(0.5); 
                opacity: 0; 
            }
        }

        .register-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 650px;
        }

        .register-card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.95), rgba(26, 26, 46, 0.85));
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 212, 255, 0.2), 0 0 40px rgba(131, 56, 236, 0.1);
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 2px solid rgba(0, 212, 255, 0.3);
            transition: all 0.3s ease;
        }

        .register-card:hover {
            box-shadow: 0 25px 70px rgba(0, 212, 255, 0.3), 0 0 50px rgba(131, 56, 236, 0.2);
            border-color: rgba(0, 212, 255, 0.5);
        }

        .register-header {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.15), rgba(131, 56, 236, 0.1));
            padding: 45px 30px;
            text-align: center;
            color: white;
            border-bottom: 2px solid rgba(0, 212, 255, 0.3);
        }

        .register-header i {
            font-size: 60px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #00d4ff, #ff006e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: glow 2.5s infinite;
            filter: drop-shadow(0 0 10px rgba(0, 212, 255, 0.4));
        }

        @keyframes glow {
            0%, 100% { 
                filter: drop-shadow(0 0 10px rgba(0, 212, 255, 0.4));
                transform: scale(1);
            }
            50% { 
                filter: drop-shadow(0 0 20px rgba(131, 56, 236, 0.8));
                transform: scale(1.05);
            }
        }

        .register-header h1 {
            margin: 0;
            font-weight: 800;
            font-size: 32px;
            background: linear-gradient(135deg, #00d4ff, #ff006e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .register-header p {
            color: rgba(0, 212, 255, 0.7);
            margin-top: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .register-body {
            padding: 40px 30px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-floating > label {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(0, 212, 255, 0.2);
            border-radius: 12px;
            padding: 14px 18px;
            transition: all 0.3s ease;
            color: #ffffff;
            font-weight: 500;
        }

        .form-control::placeholder, .form-select::placeholder {
            color: rgba(160, 160, 176, 0.5);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(0, 212, 255, 0.1);
            border-color: var(--primary-color);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3), inset 0 0 20px rgba(0, 212, 255, 0.05);
            color: #ffffff;
        }

        .form-select option {
            background: #1a1a2e;
            color: #e0e0e0;
        }

        .btn-register {
            width: 100%;
            padding: 16px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #00d4ff, #00d4ff);
            color: #0f0f1e;
            font-size: 16px;
            font-weight: 700;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 0 25px rgba(0, 212, 255, 0.4);
            cursor: pointer;
            border: 1px solid rgba(0, 212, 255, 0.5);
            margin-top: 20px;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(0, 212, 255, 0.6);
            background: linear-gradient(135deg, #00d4ff, #00e5ff);
            border-color: rgba(0, 212, 255, 0.8);
        }

        .register-footer {
            text-align: center;
            margin-top: 30px;
            color: #a0a0b0;
            font-size: 14px;
        }

        .register-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
        }

        .register-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00d4ff, #ff006e);
            transition: width 0.3s ease;
        }

        .register-footer a:hover::after {
            width: 100%;
        }

        .register-footer a:hover {
            color: #ff006e;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .register-card {
                margin: 10px;
                border-radius: 20px;
            }

            .register-header {
                padding: 35px 20px;
            }

            .register-header i {
                font-size: 50px;
            }

            .register-header h1 {
                font-size: 24px;
            }

            .register-body {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="particles" id="particles"></div>
    
    <div class="register-container animate__animated animate__fadeInDown">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h1>Registro</h1>
                <p>Crea tu cuenta en Music DB</p>
            </div>
            <div class="register-body">
                <form id="registerForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Nombres" required>
                                <label for="nombres"><i class="fas fa-user me-2"></i>Nombres</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Apellidos" required>
                                <label for="apellidos"><i class="fas fa-user me-2"></i>Apellidos</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                        <label for="email"><i class="fas fa-envelope me-2"></i>Correo Electrónico</label>
                    </div>
                    
                    <div class="form-floating">
                        <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Contraseña" required>
                        <label for="contraseña"><i class="fas fa-lock me-2"></i>Contraseña</label>
                    </div>
                    
                    <div class="form-floating">
                        <select class="form-select" id="sexo" name="sexo">
                            <option value="">Selecciona un sexo</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                        <label for="sexo"><i class="fas fa-venus-mars me-2"></i>Sexo</label>
                    </div>
                    
                    <div class="form-floating">
                        <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento">
                        <label for="fechaNacimiento"><i class="fas fa-calendar me-2"></i>Fecha de Nacimiento</label>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="paisNacimiento" name="paisNacimiento" placeholder="País">
                                <label for="paisNacimiento"><i class="fas fa-flag me-2"></i>País Nacimiento</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="paisResidencia" name="paisResidencia" placeholder="País">
                                <label for="paisResidencia"><i class="fas fa-home me-2"></i>País Residencia</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-floating">
                        <input type="text" class="form-control" id="idioma" name="idioma" placeholder="Idioma">
                        <label for="idioma"><i class="fas fa-language me-2"></i>Idioma</label>
                    </div>
                    
                    <button type="submit" class="btn btn-register">
                        <i class="fas fa-user-plus me-2"></i>Registrarse
                    </button>
                </form>
                <div class="register-footer">
                    ¿Ya tienes cuenta? <a href="../index.php">Inicia sesión aquí</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Crear partículas animadas
        const particlesContainer = document.getElementById('particles');
        for(let i = 0; i < 40; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.width = Math.random() * 8 + 3 + 'px';
            particle.style.height = particle.style.width;
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 25 + 's';
            particle.style.animationDuration = (Math.random() * 15 + 15) + 's';
            particlesContainer.appendChild(particle);
        }
        
        // Manejo del formulario de registro
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nombres = document.getElementById('nombres').value;
            const apellidos = document.getElementById('apellidos').value;
            const email = document.getElementById('email').value;
            const contraseña = document.getElementById('contraseña').value;
            const sexo = document.getElementById('sexo').value;
            const fechaNacimiento = document.getElementById('fechaNacimiento').value;
            const paisNacimiento = document.getElementById('paisNacimiento').value;
            const paisResidencia = document.getElementById('paisResidencia').value;
            const idioma = document.getElementById('idioma').value;
            
            // Mostrar loading
            Swal.fire({
                title: 'Creando cuenta...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const params = new URLSearchParams({
                action: 'register',
                nombres: nombres,
                apellidos: apellidos,
                email: email,
                contraseña: contraseña,
                sexo: sexo,
                fechaNacimiento: fechaNacimiento,
                paisNacimiento: paisNacimiento,
                paisResidencia: paisResidencia,
                idioma: idioma
            });
            
            fetch('../controllers/AuthController.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: params.toString()
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Registro Exitoso!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.href = '../index.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión. Intente nuevamente.'
                });
            });
        });
    </script>
</body>
</html>
