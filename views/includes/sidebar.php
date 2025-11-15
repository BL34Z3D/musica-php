<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-music"></i>
        <h3>Play Music</h3>
        <p>Sistema de Gestión Musical</p>
    </div>
    
    <div class="user-info">
        <i class="fas fa-user-circle fa-3x mb-2"></i>
        <h6><?php echo $_SESSION['usuario_nombre']; ?></h6>
        <small><?php echo $_SESSION['usuario_email']; ?></small>
    </div>
    
    <div class="nav-menu">
        <div class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="generos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'generos.php' ? 'active' : ''; ?>">
                <i class="fas fa-guitar"></i>
                Géneros
            </a>
        </div>
        <div class="nav-item">
            <a href="interpretes.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'interpretes.php' ? 'active' : ''; ?>">
                <i class="fas fa-microphone"></i>
                Intérpretes
            </a>
        </div>
        <div class="nav-item">
            <a href="albumes.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'albumes.php' ? 'active' : ''; ?>">
                <i class="fas fa-compact-disc"></i>
                Álbumes
            </a>
        </div>
        <div class="nav-item">
            <a href="canciones.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'canciones.php' ? 'active' : ''; ?>">
                <i class="fas fa-music"></i>
                Canciones
            </a>
        </div>
        <div class="nav-item">
            <a href="usuarios.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                Usuarios
            </a>
        </div>
        <div class="nav-item">
            <a href="calificaciones.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'calificaciones.php' ? 'active' : ''; ?>">
                <i class="fas fa-star"></i>
                Calificaciones
            </a>
        </div>
        <div class="nav-item">
            <a href="reproducciones.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reproducciones.php' ? 'active' : ''; ?>">
                <i class="fas fa-play-circle"></i>
                Reproducciones
            </a>
        </div>
        <div class="nav-item mt-3">
            <a href="#" class="nav-link" onclick="logout(); return false;" style="background: rgba(245, 87, 108, 0.2);">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesión
            </a>
        </div>
    </div>
</div>

<script>
function logout() {
    Swal.fire({
        title: '¿Cerrar sesión?',
        text: "¿Estás seguro de que deseas salir?",
        icon: 'warning',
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
</script>
