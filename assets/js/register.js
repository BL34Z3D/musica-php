$(document).ready(function() {
    // Create particles effect
    createParticles();
    
    // Register form submit
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // Validations
        const email = formData.get('email');
        const contraseña = formData.get('contraseña');
        const nombres = formData.get('nombres');
        const apellidos = formData.get('apellidos');
        
        if(!email || !contraseña || !nombres || !apellidos) {
            Swal.fire({
                icon: 'warning',
                title: 'Campos requeridos',
                text: 'Por favor complete los campos obligatorios',
                showConfirmButton: false,
                timer: 2000
            });
            return;
        }
        
        if(contraseña.length < 6) {
            Swal.fire({
                icon: 'warning',
                title: 'Contraseña débil',
                text: 'La contraseña debe tener al menos 6 caracteres',
                showConfirmButton: false,
                timer: 2000
            });
            return;
        }
        
        $.ajax({
            url: '../controllers/UsuarioController.php?action=create',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                Swal.fire({
                    title: 'Creando cuenta...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response) {
                const result = JSON.parse(response);
                if(result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Cuenta creada!',
                        text: 'Tu cuenta ha sido creada exitosamente. Ahora puedes iniciar sesión.',
                        showConfirmButton: true,
                        confirmButtonText: 'Ir al login'
                    }).then(() => {
                        window.location.href = '../index.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message,
                        confirmButtonText: 'Intentar de nuevo'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al conectar con el servidor',
                    confirmButtonText: 'Ok'
                });
            }
        });
    });
});

function createParticles() {
    const particles = document.getElementById('particles');
    const particleCount = 50;
    
    for(let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.style.position = 'absolute';
        particle.style.width = Math.random() * 5 + 2 + 'px';
        particle.style.height = particle.style.width;
        particle.style.background = 'rgba(255, 255, 255, 0.5)';
        particle.style.borderRadius = '50%';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.top = Math.random() * 100 + '%';
        particle.style.animation = `float ${Math.random() * 10 + 5}s infinite`;
        particles.appendChild(particle);
    }
}

// Add CSS animation for particles
const style = document.createElement('style');
style.textContent = `
    @keyframes float {
        0%, 100% {
            transform: translateY(0) translateX(0);
            opacity: 0;
        }
        50% {
            opacity: 1;
        }
        100% {
            transform: translateY(-100vh) translateX(${Math.random() * 100 - 50}px);
        }
    }
`;
document.head.appendChild(style);
