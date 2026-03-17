<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';
require_once '../models/Usuario.php';
require_once '../models/Cancion.php';

$database = new Database();
$db = $database->getConnection();

$usuario = new Usuario($db);
$cancion = new Cancion($db);

$usuariosStmt = $usuario->read();
$cancionesStmt = $cancion->read();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificaciones - Music DB2</title>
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
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-star me-3"></i>Gestión de Calificaciones</h2>
                    <p class="text-muted mb-0">Administra las calificaciones de canciones</p>
                </div>
                <button class="btn btn-add btn-custom" data-bs-toggle="modal" data-bs-target="#modalCalificacion" onclick="nuevaCalificacion()">
                    <i class="fas fa-plus me-2"></i>Nueva Calificación
                </button>
            </div>
        </div>
        
        <div class="content-card animate__animated animate__fadeInUp">
            <table id="tablaCalificaciones" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Canción</th>
                        <th>Calificación</th>
                        <th>Comentario</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalCalificacion" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nueva Calificación</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formCalificacion">
                        <input type="hidden" id="idCalificacion" name="idCalificacion">
                        <input type="hidden" id="action" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Usuario</label>
                                <select class="form-select" id="idUsuario" name="idUsuario" required>
                                    <option value="">Seleccionar...</option>
                                    <?php while($row = $usuariosStmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['idUsuario']; ?>"><?php echo $row['nombres'] . ' ' . $row['apellidos']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-music me-2"></i>Canción</label>
                                <select class="form-select" id="idCancion" name="idCancion" required>
                                    <option value="">Seleccionar...</option>
                                    <?php while($row = $cancionesStmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['idCancion']; ?>"><?php echo $row['titulo']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-star me-2"></i>Calificación (0-5)</label>
                            <input type="number" step="0.1" min="0" max="5" class="form-control" id="calificacion" name="calificacion" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-comment me-2"></i>Comentario</label>
                            <textarea class="form-control" id="comentario" name="comentario" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-calendar me-2"></i>Fecha</label>
                                <input type="date" class="form-control" id="fechaCalificacion" name="fechaCalificacion" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-clock me-2"></i>Hora</label>
                                <input type="time" class="form-control" id="horaCalificacion" name="horaCalificacion" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-add" onclick="guardarCalificacion()">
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
        $(document).ready(function() { 
            cargarCalificaciones();
            // Establecer fecha y hora actual por defecto
            const now = new Date();
            $('#fechaCalificacion').val(now.toISOString().split('T')[0]);
            $('#horaCalificacion').val(now.toTimeString().split(' ')[0].substring(0,5));
        });
        
        function cargarCalificaciones() {
            tabla = $('#tablaCalificaciones').DataTable({
                destroy: true,
                ajax: { url: '../controllers/CalificacionController.php?action=read', dataSrc: '' },
                columns: [
                    { data: 'idCalificacion' },
                    { 
                        data: null,
                        render: function(data) {
                            return data.nombres + ' ' + data.apellidos;
                        }
                    },
                    { data: 'cancion_titulo' },
                    { 
                        data: 'calificacion',
                        render: function(data) {
                            let stars = '';
                            for(let i = 0; i < Math.floor(data); i++) {
                                stars += '<i class="fas fa-star text-warning"></i>';
                            }
                            return stars + ' (' + data + ')';
                        }
                    },
                    { 
                        data: 'comentario',
                        render: function(data) {
                            return data ? (data.length > 50 ? data.substring(0,50) + '...' : data) : '-';
                        }
                    },
                    { data: 'fechaCalificacion' },
                    {
                        data: null,
                        render: function(data) {
                            return `
                                <button class="btn-action btn-edit" onclick='editarCalificacion(${JSON.stringify(data).replace(/'/g, "&apos;")})'>
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button class="btn-action btn-delete" onclick="eliminarCalificacion(${data.idCalificacion})">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            `;
                        }
                    }
                ],
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
            });
        }
        
        function nuevaCalificacion() {
            $('#formCalificacion')[0].reset();
            $('#action').val('create');
            $('#idCalificacion').val('');
            $('#modalTitle').text('Nueva Calificación');
            const now = new Date();
            $('#fechaCalificacion').val(now.toISOString().split('T')[0]);
            $('#horaCalificacion').val(now.toTimeString().split(' ')[0].substring(0,5));
        }
        
        function editarCalificacion(calificacion) {
            $('#idCalificacion').val(calificacion.idCalificacion);
            $('#idUsuario').val(calificacion.idUsuario);
            $('#idCancion').val(calificacion.idCancion);
            $('#calificacion').val(calificacion.calificacion);
            $('#comentario').val(calificacion.comentario);
            $('#fechaCalificacion').val(calificacion.fechaCalificacion);
            $('#horaCalificacion').val(calificacion.horaCalificacion);
            $('#action').val('update');
            $('#modalTitle').text('Editar Calificación');
            $('#modalCalificacion').modal('show');
        }
        
        function guardarCalificacion() {
            const formData = new FormData($('#formCalificacion')[0]);
            Swal.fire({ title: 'Guardando...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
            
            fetch('../controllers/CalificacionController.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({ icon: 'success', title: '¡Éxito!', text: data.message, timer: 1500, showConfirmButton: false });
                    $('#modalCalificacion').modal('hide');
                    cargarCalificaciones();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                }
            });
        }
        
        function eliminarCalificacion(id) {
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
                    formData.append('idCalificacion', id);
                    
                    fetch('../controllers/CalificacionController.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({ icon: 'success', title: 'Eliminado', text: data.message, timer: 1500, showConfirmButton: false });
                            cargarCalificaciones();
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
