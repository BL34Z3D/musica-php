<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music DB - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #00d4ff;
            --secondary-color: #ff006e;
            --tertiary-color: #8338ec;
            --primary-gradient: linear-gradient(135deg, #00d4ff, #8338ec);
            --secondary-gradient: linear-gradient(135deg, #ff006e, #8338ec);
            --success-gradient: linear-gradient(135deg, #00d4ff, #00b8d4);
            --sidebar-bg: #0a0a15;
            --sidebar-hover: #151529;
            --content-bg: #0f0f1e;
            --card-bg: #1a1a2e;
            --border-color: #00d4ff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0f1e 0%, #1a1a2e 100%);
            overflow-x: hidden;
            color: #e0e0e0;
        }
        
        /* Sidebar Moderna */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #151529 100%);
            padding: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            border-right: 2px solid var(--primary-color);
            box-shadow: 10px 0 30px rgba(0, 212, 255, 0.1);
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 35px 20px;
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(131, 56, 236, 0.1));
            text-align: center;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .sidebar-header i {
            font-size: 50px;
            color: var(--primary-color);
            margin-bottom: 10px;
            animation: glow 2s infinite;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }
        
        @keyframes glow {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 5px #00d4ff); }
            50% { transform: scale(1.05); filter: drop-shadow(0 0 15px #00d4ff); }
        }
        
        .sidebar-header h3 {
            color: white;
            margin: 0;
            font-weight: bold;
            font-size: 24px;
            background: linear-gradient(135deg, #00d4ff, #ff006e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .sidebar-header p {
            color: rgba(160, 160, 176, 0.8);
            margin: 5px 0 0 0;
            font-size: 12px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
            overflow-y: auto;
            height: calc(100vh - 200px);
        }
        
        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(192, 192, 208, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin: 5px 0;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            transform: scaleY(0);
            transform-origin: center;
            transition: transform 0.3s ease;
        }
        
        .sidebar-item:hover {
            background: rgba(0, 212, 255, 0.15);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            transform: translateX(5px);
        }
        
        .sidebar-item:hover::before {
            transform: scaleY(1);
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.2), rgba(131, 56, 236, 0.1));
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        
        .sidebar-item.active::before {
            transform: scaleY(1);
        }
        
        .sidebar-item i {
            font-size: 20px;
            width: 30px;
            margin-right: 15px;
            text-align: center;
        }
        
        .sidebar-item span {
            font-size: 15px;
            font-weight: 500;
        }
        
        /* Navbar Superior */
        .top-navbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: 70px;
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.95), rgba(26, 26, 46, 0.85));
            box-shadow: 0 4px 20px rgba(0, 212, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 999;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .navbar-left h4 {
            margin: 0;
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 15px;
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.15), rgba(131, 56, 236, 0.1));
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid var(--primary-color);
        }
        
        .user-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 212, 255, 0.4);
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.25), rgba(131, 56, 236, 0.2));
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #00d4ff, #8338ec);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.3);
        }
        
        .user-name {
            color: white;
            font-weight: 600;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #ff006e, #c2185b);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            box-shadow: 0 0 15px rgba(255, 0, 110, 0.3);
        }
        
        .logout-btn:hover {
            background: linear-gradient(135deg, #ff1744, #d81b60);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 0, 110, 0.5);
        }
        
        /* Área de Contenido */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: 70px;
            padding: 30px 40px;
            min-height: calc(100vh - 70px);
            background: linear-gradient(135deg, #0f0f1e 0%, #1a1a2e 100%);
        }
        
        .content-card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(26, 26, 46, 0.5));
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 212, 255, 0.1);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 212, 255, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .content-card:hover {
            box-shadow: 0 12px 35px rgba(0, 212, 255, 0.15);
            border-color: rgba(0, 212, 255, 0.4);
            transform: translateY(-5px);
        }
        
        .welcome-section {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.15), rgba(131, 56, 236, 0.1));
            color: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.2);
            border: 2px solid var(--primary-color);
            border-left: 5px solid var(--primary-color);
        }
        
        .welcome-section h1 {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #00d4ff, #ff006e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .welcome-section p {
            color: #a0a0b0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(26, 26, 46, 0.5));
            border-radius: 15px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid rgba(0, 212, 255, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 212, 255, 0.2);
            border-color: rgba(0, 212, 255, 0.4);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        
        .stat-icon.purple { background: linear-gradient(135deg, #8338ec, #5a189a); }
        .stat-icon.pink { background: linear-gradient(135deg, #ff006e, #c2185b); }
        .stat-icon.blue { background: linear-gradient(135deg, #00d4ff, #00b8d4); }
        .stat-icon.orange { background: linear-gradient(135deg, #ff9500, #ff6d00); }
        
        .stat-info h3 {
            margin: 0;
            font-size: 32px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-info p {
            margin: 5px 0 0 0;
            color: #a0a0b0;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .top-navbar {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Moderna -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-music"></i>
            <h3>Music DB</h3>
            <p>Sistema de Gestión Musical</p>
        </div>
        <div class="sidebar-menu">
            <a href="#" class="sidebar-item active" data-section="home">
                <i class="fas fa-home"></i>
                <span>Inicio</span>
            </a>
            <a href="#" class="sidebar-item" data-section="generos">
                <i class="fas fa-guitar"></i>
                <span>Géneros</span>
            </a>
            <a href="#" class="sidebar-item" data-section="interpretes">
                <i class="fas fa-microphone"></i>
                <span>Intérpretes</span>
            </a>
            <a href="#" class="sidebar-item" data-section="albumes">
                <i class="fas fa-compact-disc"></i>
                <span>Álbumes</span>
            </a>
            <a href="#" class="sidebar-item" data-section="canciones">
                <i class="fas fa-music"></i>
                <span>Canciones</span>
            </a>
            <a href="#" class="sidebar-item" data-section="usuarios">
                <i class="fas fa-users"></i>
                <span>Usuarios</span>
            </a>
            <a href="#" class="sidebar-item" data-section="calificaciones">
                <i class="fas fa-star"></i>
                <span>Calificaciones</span>
            </a>
            <a href="#" class="sidebar-item" data-section="reproducciones">
                <i class="fas fa-play-circle"></i>
                <span>Reproducciones</span>
            </a>
        </div>
    </div>

    <!-- Navbar Superior -->
    <div class="top-navbar">
        <div class="navbar-left">
            <h4 id="page-title">Dashboard - Inicio</h4>
        </div>
        <div class="navbar-right">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span class="user-name"><?php echo $_SESSION['usuario_nombre']; ?></span>
            </div>
            <button class="logout-btn" onclick="logout()">
                <i class="fas fa-sign-out-alt me-2"></i>Salir
            </button>
        </div>
    </div>

    <!-- Área de Contenido Principal -->
    <div class="main-content">
        <div id="content-container">
            <!-- Welcome Section -->
            <div class="welcome-section animate__animated animate__fadeInDown">
                <h1>¡Bienvenido, <?php echo explode(' ', $_SESSION['usuario_nombre'])[0]; ?>! 🎵</h1>
                <p>Gestiona toda tu biblioteca musical desde un solo lugar</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <div class="stat-icon purple">
                        <i class="fas fa-guitar"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="stat-generos">0</h3>
                        <p>Géneros Musicales</p>
                    </div>
                </div>
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <div class="stat-icon pink">
                        <i class="fas fa-microphone"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="stat-interpretes">0</h3>
                        <p>Intérpretes</p>
                    </div>
                </div>
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <div class="stat-icon blue">
                        <i class="fas fa-compact-disc"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="stat-albumes">0</h3>
                        <p>Álbumes</p>
                    </div>
                </div>
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                    <div class="stat-icon orange">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="stat-canciones">0</h3>
                        <p>Canciones</p>
                    </div>
                </div>
            </div>

            <!-- Dynamic Content Area -->
            <div class="content-card mt-4 d-none" id="dynamic-content">
                <!-- El contenido dinámico se cargará aquí -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="crud_functions.js"></script>
    <script>
        // Función de logout
        function logout() {
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: '¿Estás seguro de que deseas salir?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#667eea',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('../controllers/AuthController.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'action=logout'
                    })
                    .then(() => {
                        window.location.href = '../index.php';
                    });
                }
            });
        }

        // Manejo del menú lateral
        document.querySelectorAll('.sidebar-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover active de todos
                document.querySelectorAll('.sidebar-item').forEach(i => i.classList.remove('active'));
                
                // Agregar active al clickeado
                this.classList.add('active');
                
                // Obtener sección
                const section = this.getAttribute('data-section');
                
                // Actualizar título
                const titles = {
                    'home': 'Dashboard - Inicio',
                    'generos': 'Géneros Musicales',
                    'interpretes': 'Intérpretes',
                    'albumes': 'Álbumes',
                    'canciones': 'Canciones',
                    'usuarios': 'Usuarios',
                    'calificaciones': 'Calificaciones',
                    'reproducciones': 'Reproducciones'
                };
                
                document.getElementById('page-title').textContent = titles[section];
                
                // Mostrar/ocultar contenido
                if(section === 'home') {
                    document.querySelector('.welcome-section').classList.remove('d-none');
                    document.querySelector('.stats-grid').classList.remove('d-none');
                    document.getElementById('dynamic-content').classList.add('d-none');
                    document.getElementById('dynamic-content').innerHTML = ''; // Limpiar contenido
                } else {
                    document.querySelector('.welcome-section').classList.add('d-none');
                    document.querySelector('.stats-grid').classList.add('d-none');
                    document.getElementById('dynamic-content').classList.remove('d-none');
                    loadSection(section);
                }
            });
        });

        // Cargar estadísticas al inicio
        function loadStats() {
            // Obtener estadísticas reales de la base de datos
            Promise.all([
                fetch('../controllers/GeneroController.php?action=read').then(r => r.json()),
                fetch('../controllers/InterpreteController.php?action=read').then(r => r.json()),
                fetch('../controllers/AlbumController.php?action=read').then(r => r.json()),
                fetch('../controllers/CancionController.php?action=read').then(r => r.json())
            ]).then(([generos, interpretes, albumes, canciones]) => {
                // Animar los valores reales
                animateValue('stat-generos', 0, generos.length, 1000);
                animateValue('stat-interpretes', 0, interpretes.length, 1200);
                animateValue('stat-albumes', 0, albumes.length, 1400);
                animateValue('stat-canciones', 0, canciones.length, 1600);
            }).catch(error => {
                console.error('Error al cargar estadísticas:', error);
                // Mostrar 0 si hay error
                document.getElementById('stat-generos').textContent = '0';
                document.getElementById('stat-interpretes').textContent = '0';
                document.getElementById('stat-albumes').textContent = '0';
                document.getElementById('stat-canciones').textContent = '0';
            });
        }

        // Animar números
        function animateValue(id, start, end, duration) {
            const element = document.getElementById(id);
            
            // Si el valor final es 0 o muy pequeño, mostrarlo directamente
            if(end === 0 || end === start) {
                element.textContent = end;
                return;
            }
            
            const range = end - start;
            const increment = end > start ? 1 : -1;
            const stepTime = Math.abs(Math.floor(duration / range));
            let current = start;
            
            const timer = setInterval(() => {
                current += increment;
                element.textContent = current;
                if (current === end) {
                    clearInterval(timer);
                }
            }, stepTime);
        }

        // Cargar sección dinámica
        function loadSection(section) {
            const content = document.getElementById('dynamic-content');
            
            // Mostrar loader
            content.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-3">Cargando ${getTitle(section)}...</p>
                </div>
            `;
            
            // Mapeo de secciones a archivos
            const sectionFiles = {
                'generos': 'generos.php',
                'interpretes': 'interpretes.php',
                'albumes': 'albumes.php',
                'canciones': 'canciones.php',
                'usuarios': 'usuarios.php',
                'calificaciones': 'calificaciones.php',
                'reproducciones': 'reproducciones.php'
            };
            
            const file = sectionFiles[section];
            
            if(file) {
                // Cargar contenido via AJAX
                fetch(file)
                    .then(response => {
                        if(!response.ok) throw new Error('Error al cargar');
                        return response.text();
                    })
                    .then(html => {
                        content.innerHTML = html;
                        // Inicializar DataTables si existe
                        if(typeof initDataTable === 'function') {
                            initDataTable();
                        }
                    })
                    .catch(error => {
                        content.innerHTML = `
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                No se pudo cargar el contenido. Creando vista...
                            </div>
                        `;
                        // Crear vista temporal inline
                        createTempView(section, content);
                    });
            }
        }
        
        // Crear vista temporal inline cuando no existe el archivo
        function createTempView(section, container) {
            const templates = {
                'canciones': createCancionesView,
                'generos': createGenerosView,
                'interpretes': createInterpretesView,
                'albumes': createAlbumesView,
                'usuarios': createUsuariosView,
                'calificaciones': createCalificacionesView,
                'reproducciones': createReproduccionesView
            };
            
            if(templates[section]) {
                templates[section](container);
            }
        }

        function getIcon(section) {
            const icons = {
                'generos': 'guitar',
                'interpretes': 'microphone',
                'albumes': 'compact-disc',
                'canciones': 'music',
                'usuarios': 'users',
                'calificaciones': 'star',
                'reproducciones': 'play-circle'
            };
            return icons[section] || 'folder';
        }

        function getTitle(section) {
            const titles = {
                'generos': 'Géneros Musicales',
                'interpretes': 'Intérpretes',
                'albumes': 'Álbumes',
                'canciones': 'Canciones',
                'usuarios': 'Usuarios',
                'calificaciones': 'Calificaciones',
                'reproducciones': 'Reproducciones'
            };
            return titles[section];
        }

        // Cargar stats al cargar la página
        window.addEventListener('load', loadStats);
        
        // ==================== VISTAS CRUD INLINE ====================
        
        // Vista de Canciones
        function createCancionesView(container) {
            container.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-music me-3"></i>Canciones</h2>
                    <button class="btn btn-primary" onclick="showCancionModal()">
                        <i class="fas fa-plus me-2"></i>Nueva Canción
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="cancionesTable" class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Duración</th>
                                <th>Género</th>
                                <th>Intérprete</th>
                                <th>Álbum</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="cancionesBody">
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div class="spinner-border" role="status"></div>
                                    <p>Cargando canciones...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            `;
            
            loadCanciones();
        }
        
        // Cargar canciones
        function loadCanciones() {
            fetch('../controllers/CancionController.php?action=read')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('cancionesBody');
                    if(data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="8" class="text-center">No hay canciones registradas</td></tr>';
                        return;
                    }
                    
                    tbody.innerHTML = data.map(cancion => {
                        const tituloEscapado = (cancion.titulo || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
                        return `
                        <tr>
                            <td>${cancion.idCancion}</td>
                            <td><strong>${cancion.titulo}</strong></td>
                            <td>${cancion.duracion}</td>
                            <td><span class="badge bg-info">${cancion.genero_nombre || 'N/A'}</span></td>
                            <td>${cancion.interprete_nombre || 'N/A'}</td>
                            <td>${cancion.album_titulo || 'N/A'}</td>
                            <td>${cancion.fechaLanzamiento}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editCancion(${cancion.idCancion})" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteCancion(${cancion.idCancion}, '${tituloEscapado}')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `}).join('');
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('cancionesBody').innerHTML = 
                        '<tr><td colspan="8" class="text-center text-danger">Error al cargar canciones</td></tr>';
                });
        }
        
        // Modal para crear/editar canción
        function showCancionModal(id = null) {
            const isEdit = id !== null;
            
            Swal.fire({
                title: isEdit ? 'Editar Canción' : 'Nueva Canción',
                html: `
                    <form id="cancionForm" class="text-start">
                        <input type="hidden" id="idCancion" value="${id || ''}">
                        <div class="mb-3">
                            <label class="form-label">Título *</label>
                            <input type="text" class="form-control" id="titulo" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duración *</label>
                                <input type="time" step="1" class="form-control" id="duracion" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempo (BPM)</label>
                                <input type="number" class="form-control" id="tempoBPM">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Idioma *</label>
                                <input type="text" class="form-control" id="idioma" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha Lanzamiento *</label>
                                <input type="date" class="form-control" id="fechaLanzamiento" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="esInstrumental">
                                <label class="form-check-label" for="esInstrumental">
                                    Es Instrumental
                                </label>
                            </div>
                        </div>
                        <div id="selectsContainer" class="text-center">
                            <div class="spinner-border" role="status"></div>
                            <p>Cargando opciones...</p>
                        </div>
                    </form>
                `,
                width: '600px',
                showCancelButton: true,
                confirmButtonText: isEdit ? 'Actualizar' : 'Guardar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#667eea',
                didOpen: () => {
                    loadCancionSelects(id);
                },
                preConfirm: () => {
                    return saveCancion(isEdit);
                }
            });
        }
        
        // Cargar selects de género, intérprete, álbum
        function loadCancionSelects(cancionId = null) {
            console.log('Cargando selects para canción ID:', cancionId);
            
            Promise.all([
                fetch('../controllers/GeneroController.php?action=read').then(r => r.json()),
                fetch('../controllers/InterpreteController.php?action=read').then(r => r.json()),
                fetch('../controllers/AlbumController.php?action=read').then(r => r.json()),
                cancionId ? fetch(`../controllers/CancionController.php?action=readOne&id=${cancionId}`).then(r => r.json()) : Promise.resolve(null)
            ]).then(([generos, interpretes, albumes, cancionData]) => {
                console.log('Datos de canción cargados:', cancionData);
                
                document.getElementById('selectsContainer').innerHTML = `
                    <div class="mb-3">
                        <label class="form-label">Género</label>
                        <select class="form-select" id="idGenero">
                            <option value="">Seleccionar...</option>
                            ${generos.map(g => `<option value="${g.idGenero}">${g.nombre}</option>`).join('')}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Intérprete Principal</label>
                        <select class="form-select" id="idInterpretePrincipal">
                            <option value="">Seleccionar...</option>
                            ${interpretes.map(i => `<option value="${i.idInterprete}">${i.nombre}</option>`).join('')}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Álbum Original</label>
                        <select class="form-select" id="idAlbumOriginal">
                            <option value="">Seleccionar...</option>
                            ${albumes.map(a => `<option value="${a.idAlbum}">${a.titulo}</option>`).join('')}
                        </select>
                    </div>
                `;
                
                // Si es edición, llenar los datos
                if(cancionData) {
                    console.log('Llenando datos del formulario...');
                    document.getElementById('titulo').value = cancionData.titulo || '';
                    document.getElementById('duracion').value = cancionData.duracion || '';
                    document.getElementById('tempoBPM').value = cancionData.tempoBPM || '';
                    document.getElementById('idioma').value = cancionData.idioma || '';
                    document.getElementById('fechaLanzamiento').value = cancionData.fechaLanzamiento || '';
                    document.getElementById('esInstrumental').checked = cancionData.esInstrumental == 1;
                    document.getElementById('idGenero').value = cancionData.idGenero || '';
                    document.getElementById('idInterpretePrincipal').value = cancionData.idInterpretePrincipal || '';
                    document.getElementById('idAlbumOriginal').value = cancionData.idAlbumOriginal || '';
                    console.log('Formulario llenado correctamente');
                }
            }).catch(error => {
                console.error('Error al cargar selects:', error);
                document.getElementById('selectsContainer').innerHTML = 
                    '<div class="alert alert-danger">Error al cargar opciones: ' + error.message + '</div>';
            });
        }
        
        // Guardar canción
        function saveCancion(isEdit) {
            // Validar campos requeridos
            const titulo = document.getElementById('titulo').value.trim();
            const duracion = document.getElementById('duracion').value;
            const idioma = document.getElementById('idioma').value.trim();
            const fechaLanzamiento = document.getElementById('fechaLanzamiento').value;
            
            if(!titulo) {
                Swal.showValidationMessage('El título es requerido');
                return false;
            }
            if(!duracion) {
                Swal.showValidationMessage('La duración es requerida');
                return false;
            }
            if(!idioma) {
                Swal.showValidationMessage('El idioma es requerido');
                return false;
            }
            if(!fechaLanzamiento) {
                Swal.showValidationMessage('La fecha de lanzamiento es requerida');
                return false;
            }
            
            const formData = new FormData();
            const id = document.getElementById('idCancion').value;
            
            if(isEdit && id) formData.append('idCancion', id);
            formData.append('titulo', titulo);
            formData.append('duracion', duracion);
            formData.append('tempoBPM', document.getElementById('tempoBPM').value || '');
            formData.append('idioma', idioma);
            formData.append('fechaLanzamiento', fechaLanzamiento);
            formData.append('esInstrumental', document.getElementById('esInstrumental').checked ? '1' : '0');
            formData.append('idGenero', document.getElementById('idGenero').value || '');
            formData.append('idInterpretePrincipal', document.getElementById('idInterpretePrincipal').value || '');
            formData.append('idAlbumOriginal', document.getElementById('idAlbumOriginal').value || '');
            
            const action = isEdit ? 'update' : 'create';
            
            return fetch(`../controllers/CancionController.php?action=${action}`, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }
                return response.text();
            })
            .then(text => {
                console.log('Respuesta del servidor:', text);
                try {
                    const data = JSON.parse(text);
                    if(data.success) {
                        Swal.fire('¡Éxito!', data.message, 'success');
                        loadCanciones();
                        return true;
                    } else {
                        Swal.showValidationMessage(data.message || 'Error al guardar la canción');
                        return false;
                    }
                } catch(e) {
                    console.error('Error al parsear JSON:', e);
                    console.error('Respuesta recibida:', text);
                    Swal.showValidationMessage('Error en la respuesta del servidor');
                    return false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.showValidationMessage('Error de conexión: ' + error.message);
                return false;
            });
        }
        
        // Editar canción
        function editCancion(id) {
            console.log('Editando canción ID:', id);
            if(!id) {
                Swal.fire('Error', 'ID de canción no válido', 'error');
                return;
            }
            showCancionModal(id);
        }
        
        // Eliminar canción
        function deleteCancion(id, titulo) {
            Swal.fire({
                title: '¿Eliminar canción?',
                text: `¿Estás seguro de eliminar "${titulo}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);
                    
                    fetch('../controllers/CancionController.php?action=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire('Eliminado', data.message, 'success');
                            loadCanciones();
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            });
        }
        
        // Vistas simplificadas para otras secciones
        function createGenerosView(container) {
            container.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-guitar me-3"></i>Géneros Musicales</h2>
                    <button class="btn btn-primary" onclick="showGeneroModal()">
                        <i class="fas fa-plus me-2"></i>Nuevo Género
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="generosBody">
                            <tr><td colspan="3" class="text-center">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            `;
            loadGeneros();
        }
        
        function loadGeneros() {
            fetch('../controllers/GeneroController.php?action=read')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('generosBody');
                    if(data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="3" class="text-center">No hay géneros</td></tr>';
                        return;
                    }
                    tbody.innerHTML = data.map(g => `
                        <tr>
                            <td>${g.idGenero}</td>
                            <td><strong>${g.nombre}</strong></td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editGenero(${g.idGenero}, '${g.nombre}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteGenero(${g.idGenero}, '${g.nombre}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `).join('');
                });
        }
        
        function showGeneroModal(id = null, nombre = '') {
            Swal.fire({
                title: id ? 'Editar Género' : 'Nuevo Género',
                html: `
                    <div class="text-start">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Género *</label>
                            <input type="text" id="nombreGenero" class="form-control" placeholder="Ej: Rock, Pop, Jazz..." value="${nombre}">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar',
                preConfirm: () => {
                    const nombre = document.getElementById('nombreGenero').value.trim();
                    if(!nombre) {
                        Swal.showValidationMessage('El nombre es requerido');
                        return false;
                    }
                    const formData = new FormData();
                    if(id) formData.append('idGenero', id);
                    formData.append('nombre', nombre);
                    
                    const action = id ? 'update' : 'create';
                    const url = `../controllers/GeneroController.php?action=${action}`;
                    
                    console.log('URL de petición:', url);
                    console.log('Datos a enviar:', {nombre: nombre, id: id});
                    
                    return fetch(url, {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => {
                        console.log('Status:', r.status);
                        if(!r.ok) throw new Error('Error del servidor: ' + r.status);
                        return r.text();
                    })
                    .then(text => {
                        console.log('Respuesta del servidor:', text);
                        try {
                            const data = JSON.parse(text);
                            if(data.success) {
                                Swal.fire('¡Éxito!', data.message, 'success');
                                loadGeneros();
                                return true;
                            } else {
                                console.error('Error en respuesta:', data);
                                Swal.showValidationMessage(data.message || 'Error desconocido');
                                return false;
                            }
                        } catch(e) {
                            console.error('Error al parsear JSON:', e);
                            console.error('Texto recibido:', text);
                            Swal.showValidationMessage('Error: respuesta inválida del servidor');
                            return false;
                        }
                    })
                    .catch(error => {
                        console.error('Error en fetch:', error);
                        Swal.showValidationMessage('Error: ' + error.message);
                        return false;
                    });
                }
            });
        }
        
        function editGenero(id, nombre) {
            showGeneroModal(id, nombre);
        }
        
        function deleteGenero(id, nombre) {
            Swal.fire({
                title: '¿Eliminar?',
                text: `¿Eliminar "${nombre}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);
                    fetch('../controllers/GeneroController.php?action=delete', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire('Eliminado', data.message, 'success');
                            loadGeneros();
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            });
        }
        
        function createInterpretesView(container) {
            container.innerHTML = '<h2><i class="fas fa-microphone me-3"></i>Intérpretes</h2><p>Vista en desarrollo...</p>';
        }
        
        function createAlbumesView(container) {
            container.innerHTML = '<h2><i class="fas fa-compact-disc me-3"></i>Álbumes</h2><p>Vista en desarrollo...</p>';
        }
        
        function createUsuariosView(container) {
            container.innerHTML = '<h2><i class="fas fa-users me-3"></i>Usuarios</h2><p>Vista en desarrollo...</p>';
        }
        
        function createCalificacionesView(container) {
            container.innerHTML = '<h2><i class="fas fa-star me-3"></i>Calificaciones</h2><p>Vista en desarrollo...</p>';
        }
        
        function createReproduccionesView(container) {
            container.innerHTML = '<h2><i class="fas fa-play-circle me-3"></i>Reproducciones</h2><p>Vista en desarrollo...</p>';
        }
    </script>
</body>
</html>
