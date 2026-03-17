<?php
session_start();
if(isset($_SESSION['usuario_id'])) {
    header("Location: views/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music DB2 - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            overflow: hidden;
            color: #e0e0e0;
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
            background: radial-gradient(circle, #00d4ff, rgba(0, 212, 255, 0));
            border-radius: 50%;
            animation: float 20s infinite;
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.6);
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0) translateX(0) scale(1); 
                opacity: 0; 
            }
            10% { opacity: 0.8; }
            90% { opacity: 0.8; }
            100% { 
                transform: translateY(-100vh) translateX(100px) scale(0.5); 
                opacity: 0; 
            }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .login-card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.95), rgba(26, 26, 46, 0.85));
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 212, 255, 0.2), 0 0 40px rgba(131, 56, 236, 0.1);
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 2px solid rgba(0, 212, 255, 0.3);
            transition: all 0.3s ease;
        }

        .login-card:hover {
            box-shadow: 0 25px 70px rgba(0, 212, 255, 0.3), 0 0 50px rgba(131, 56, 236, 0.2);
            border-color: rgba(0, 212, 255, 0.5);
        }

        .login-header {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.15), rgba(131, 56, 236, 0.1));
            padding: 50px 30px;
            text-align: center;
            color: white;
            border-bottom: 2px solid rgba(0, 212, 255, 0.3);
        }

        .login-header i {
            font-size: 70px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #00d4ff, #ff006e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: glow 2.5s infinite;
            text-shadow: 0 0 30px rgba(0, 212, 255, 0.5);
            filter: drop-shadow(0 0 10px rgba(0, 212, 255, 0.4));
        }

        @keyframes glow {
            0%, 100% { 
                filter: drop-shadow(0 0 10px rgba(0, 212, 255, 0.4));
                transform: scale(1);
            }
            50% { 
                filter: drop-shadow(0 0 20px rgba(0, 212, 255, 0.8));
                transform: scale(1.05);
            }
        }

        .login-header h2 {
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

        .login-header p {
            color: rgba(0, 212, 255, 0.7);
            margin-top: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-floating {
            margin-bottom: 25px;
        }

        .form-floating > label {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(0, 212, 255, 0.2);
            border-radius: 12px;
            padding: 14px 18px;
            transition: all 0.3s ease;
            color: #ffffff;
            font-weight: 500;
        }

        .form-control::placeholder {
            color: rgba(160, 160, 176, 0.5);
        }

        .form-control:focus {
            background: rgba(0, 212, 255, 0.1);
            border-color: var(--primary-color);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3), inset 0 0 20px rgba(0, 212, 255, 0.05);
            color: #ffffff;
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px rgba(26, 26, 46, 0.8) inset, 0 0 20px rgba(0, 212, 255, 0.3) !important;
            -webkit-text-fill-color: #ffffff !important;
        }

        .btn-login {
            width: 100%;
            padding: 16px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #00d4ff, #00d4ff);
            color: #0f0f1e;
            font-size: 16px;
            font-weight: 700;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 0 25px rgba(0, 212, 255, 0.4);
            cursor: pointer;
            border: 1px solid rgba(0, 212, 255, 0.5);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(0, 212, 255, 0.6);
            background: linear-gradient(135deg, #00d4ff, #00e5ff);
            border-color: rgba(0, 212, 255, 0.8);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .register-link {
            text-align: center;
            margin-top: 30px;
            color: #a0a0b0;
            font-size: 14px;
        }

        .register-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
        }

        .register-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00d4ff, #ff006e);
            transition: width 0.3s ease;
        }

        .register-link a:hover::after {
            width: 100%;
        }

        .register-link a:hover {
            color: #ff006e;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .login-card {
                margin: 10px;
                border-radius: 20px;
            }

            .login-header {
                padding: 40px 20px;
            }

            .login-header i {
                font-size: 60px;
            }

            .login-header h2 {
                font-size: 26px;
            }

            .login-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="particles" id="particles"></div>
    
    <div class="login-container animate__animated animate__fadeInDown">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-music"></i>
                <h2>sistema de gestion de musica</h2>
                <p class="mb-0">Omar nagera</p>
            </div>
            <div class="login-body">
                <form id="loginForm">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" placeholder="Email" required>
                        <label for="email"><i class="fas fa-envelope me-2"></i>Correo Electrónico</label>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" placeholder="Contraseña" required>
                        <label for="password"><i class="fas fa-lock me-2"></i>Contraseña</label>
                    </div>
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </button>
                </form>
                <div class="register-link">
                    ¿No tienes cuenta? <a href="views/register.php">Regístrate aquí</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Crear partículas animadas
        const particlesContainer = document.getElementById('particles');
        for(let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.width = Math.random() * 5 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            particlesContainer.appendChild(particle);
        }
        
        // Manejo del formulario de login
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            // Mostrar loading
            Swal.fire({
                title: 'Iniciando sesión...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('controllers/AuthController.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=login&email=' + encodeURIComponent(email) + '&password=' + encodeURIComponent(password)
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Bienvenido!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = 'views/dashboard.php';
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
