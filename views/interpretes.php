<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

// Obtener géneros para el select
require_once '../config/database.php';
require_once '../models/Genero.php';

$database = new Database();
$db = $database->getConnection();
$genero = new Genero($db);
$generosStmt = $genero->read();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intérpretes - Music DB2</title>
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
                    <h2><i class="fas fa-microphone me-3"></i>Gestión de Intérpretes</h2>
                    <p class="text-muted mb-0">Administra los artistas y bandas del sistema</p>
                </div>
                <button class="btn btn-add btn-custom" data-bs-toggle="modal" data-bs-target="#modalInterprete" onclick="nuevoInterprete()">
                    <i class="fas fa-plus me-2"></i>Nuevo Intérprete
                </button>
            </div>
        </div>
        
        <div class="content-card animate__animated animate__fadeInUp">
            <table id="tablaInterpretes" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Año Inicio</th>
                        <th>Año Retiro</th>
                        <th>Género</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalInterprete" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nuevo Intérprete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formInterprete">
                        <input type="hidden" id="idInterprete" name="idInterprete">
                        <input type="hidden" id="action" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-users me-2"></i>Tipo de Intérprete</label>
                                <select class="form-select" id="tipoInterprete" name="tipoInterprete" required>
                                    <option value="Solista">Solista</option>
                                    <option value="Banda">Banda</option>
                                    <option value="Dúo">Dúo</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-calendar me-2"></i>Año de Lanzamiento</label>
                                <input type="number" class="form-control" id="añoLanzamiento" name="añoLanzamiento" min="1900" max="2100">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-calendar-times me-2"></i>Año de Retiro</label>
                                <input type="number" class="form-control" id="añoRetiro" name="añoRetiro" min="1900" max="2100">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-guitar me-2"></i>Género Principal</label>
                            <select class="form-select" id="idGeneroPrincipal" name="idGeneroPrincipal">
                                <option value="">Seleccionar...</option>
                                <?php while($row = $generosStmt->fetch(PDO::FETCH_ASSOC)): ?>
                                    <option value="<?php echo $row['idGenero']; ?>"><?php echo $row['nombre']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-add" onclick="guardarInterprete()">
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
            cargarInterpretes();
        });
        
        function cargarInterpretes() {
            tabla = $('#tablaInterpretes').DataTable({
                destroy: true,
                ajax: {
                    url: '../controllers/InterpreteController.php?action=read',
                    dataSrc: ''
                },
                columns: [
                    { data: 'idInterprete' },
                    { data: 'nombre' },
                    { data: 'tipoInterprete' },
                    { data: 'añoLanzamiento' },
                    { data: 'añoRetiro', defaultContent: '-' },
                    { data: 'genero_nombre', defaultContent: 'Sin género' },
                    {
                        data: null,
                        render: function(data) {
                            return `
                                <button class="btn-action btn-edit" onclick='editarInterprete(${JSON.stringify(data)})'>
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button class="btn-action btn-delete" onclick="eliminarInterprete(${data.idInterprete})">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            `;
                        }
                    }
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                }
            });
        }
        
        function nuevoInterprete() {
            $('#formInterprete')[0].reset();
            $('#action').val('create');
            $('#idInterprete').val('');
            $('#modalTitle').text('Nuevo Intérprete');
        }
        
        function editarInterprete(interprete) {
            $('#idInterprete').val(interprete.idInterprete);
            $('#nombre').val(interprete.nombre);
            $('#tipoInterprete').val(interprete.tipoInterprete);
            $('#añoLanzamiento').val(interprete.añoLanzamiento);
            $('#añoRetiro').val(interprete.añoRetiro);
            $('#idGeneroPrincipal').val(interprete.idGeneroPrincipal);
            $('#action').val('update');
            $('#modalTitle').text('Editar Intérprete');
            $('#modalInterprete').modal('show');
        }
        
        function guardarInterprete() {
            const formData = new FormData($('#formInterprete')[0]);
            
            Swal.fire({
                title: 'Guardando...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('../controllers/InterpreteController.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => { 
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#modalInterprete').modal('hide');
                    cargarInterpretes();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error en guardarInterprete:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Comunicación',
                    text: 'No se pudo comunicar con el servidor. Revisa la consola del navegador (F12) para más detalles.'
                });
            });
        }
        
        function eliminarInterprete(id) {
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
                    formData.append('idInterprete', id);
                    
                    fetch('../controllers/InterpreteController.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => { 
                        if(data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Eliminado',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            cargarInterpretes();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message
                            });
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>
