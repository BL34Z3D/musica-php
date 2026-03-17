<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Play Music</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/datatables-custom.css">
    <link rel="stylesheet" href="css/table-text-fix.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="page-header animate__animated animate__fadeInDown">
            <div>
                <h2><i class="fas fa-users me-3"></i>Gestión de Usuarios</h2>
                <p class="text-muted mb-0">Administra los usuarios del sistema</p>
            </div>
        </div>
        
        <div class="content-card animate__animated animate__fadeInUp">
            <table id="tablaUsuarios" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Sexo</th>
                        <th>País</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalUsuario" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formUsuario">
                        <input type="hidden" id="idUsuario" name="idUsuario">
                        <input type="hidden" id="action" name="action" value="update">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Nombres</label>
                                <input type="text" class="form-control" id="nombres" name="nombres" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Apellidos</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-venus-mars me-2"></i>Sexo</label>
                                <select class="form-select" id="sexo" name="sexo" required>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-calendar me-2"></i>Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-flag me-2"></i>País de Nacimiento</label>
                                <input type="text" class="form-control" id="paisNacimiento" name="paisNacimiento" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-home me-2"></i>País de Residencia</label>
                                <input type="text" class="form-control" id="paisResidencia" name="paisResidencia" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-language me-2"></i>Idioma</label>
                            <input type="text" class="form-control" id="idioma" name="idioma" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-add" onclick="guardarUsuario()">
                        <i class="fas fa-save me-2"></i>Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let tabla;
        $(document).ready(function() { cargarUsuarios(); });
        
        function cargarUsuarios() {
            tabla = $('#tablaUsuarios').DataTable({
                destroy: true,
                ajax: { url: '../controllers/UsuarioController.php?action=read', dataSrc: '' },
                columns: [
                    { data: 'idUsuario' },
                    { data: 'email' },
                    { data: 'nombres' },
                    { data: 'apellidos' },
                    { data: 'sexo' },
                    { data: 'paisResidencia' },
                    { data: 'fechaRegistro' },
                    {
                        data: null,
                        render: function(data) {
                            return `
                                <button class="btn-action btn-edit" onclick='editarUsuario(${JSON.stringify(data).replace(/'/g, "&apos;")})'>
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button class="btn-action btn-delete" onclick="eliminarUsuario(${data.idUsuario})">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            `;
                        }
                    }
                ],
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
            });
        }
        
        function editarUsuario(usuario) {
            $('#idUsuario').val(usuario.idUsuario);
            $('#email').val(usuario.email);
            $('#nombres').val(usuario.nombres);
            $('#apellidos').val(usuario.apellidos);
            $('#sexo').val(usuario.sexo);
            $('#fechaNacimiento').val(usuario.fechaNacimiento);
            $('#paisNacimiento').val(usuario.paisNacimiento);
            $('#paisResidencia').val(usuario.paisResidencia);
            $('#idioma').val(usuario.idioma);
            $('#modalUsuario').modal('show');
        }
        
        function guardarUsuario() {
            const formData = new FormData($('#formUsuario')[0]);
            Swal.fire({ title: 'Guardando...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
            
            fetch('../controllers/UsuarioController.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({ icon: 'success', title: '¡Éxito!', text: data.message, timer: 1500, showConfirmButton: false });
                    $('#modalUsuario').modal('hide');
                    cargarUsuarios();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                }
            });
        }
        
        function eliminarUsuario(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede revertir",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f5576c',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'delete');
                    formData.append('idUsuario', id);
                    
                    fetch('../controllers/UsuarioController.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({ icon: 'success', title: 'Eliminado', text: data.message, timer: 1500, showConfirmButton: false });
                            cargarUsuarios();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>
