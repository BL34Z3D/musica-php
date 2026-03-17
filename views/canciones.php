<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';
require_once '../models/Genero.php';
require_once '../models/Album.php';
require_once '../models/Interprete.php';

$database = new Database();
$db = $database->getConnection();

$genero = new Genero($db);
$album = new Album($db);
$interprete = new Interprete($db);

$generosStmt = $genero->read();
$albumesStmt = $album->read();
$interpretesStmt = $interprete->read();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canciones - Music DB2</title>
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
                    <h2><i class="fas fa-music me-3"></i>Gestión de Canciones</h2>
                    <p class="text-muted mb-0">Administra las canciones del sistema</p>
                </div>
                <button class="btn btn-add btn-custom" data-bs-toggle="modal" data-bs-target="#modalCancion" onclick="nuevoCancion()">
                    <i class="fas fa-plus me-2"></i>Nueva Canción
                </button>
            </div>
        </div>
        
        <div class="content-card animate__animated animate__fadeInUp">
            <table id="tablaCanciones" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Duración</th>
                        <th>Intérprete</th>
                        <th>Álbum</th>
                        <th>Género</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalCancion" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nueva Canción</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formCancion">
                        <input type="hidden" id="idCancion" name="idCancion">
                        <input type="hidden" id="action" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label"><i class="fas fa-heading me-2"></i>Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><i class="fas fa-clock me-2"></i>Duración (HH:MM:SS)</label>
                                <input type="time" step="1" class="form-control" id="duracion" name="duracion" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-microphone me-2"></i>Intérprete</label>
                                <select class="form-select" id="idInterpretePrincipal" name="idInterpretePrincipal">
                                    <option value="">Seleccionar...</option>
                                    <?php while($row = $interpretesStmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['idInterprete']; ?>"><?php echo $row['nombre']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-compact-disc me-2"></i>Álbum</label>
                                <select class="form-select" id="idAlbumOriginal" name="idAlbumOriginal">
                                    <option value="">Seleccionar...</option>
                                    <?php while($row = $albumesStmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['idAlbum']; ?>"><?php echo $row['titulo']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-guitar me-2"></i>Género</label>
                                <select class="form-select" id="idGenero" name="idGenero">
                                    <option value="">Seleccionar...</option>
                                    <?php 
                                    $generosStmt2 = $genero->read();
                                    while($row = $generosStmt2->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['idGenero']; ?>"><?php echo $row['nombre']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label"><i class="fas fa-tachometer-alt me-2"></i>Tempo (BPM)</label>
                                <input type="number" class="form-control" id="tempoBPM" name="tempoBPM">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label"><i class="fas fa-language me-2"></i>Idioma</label>
                                <input type="text" class="form-control" id="idioma" name="idioma">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="fas fa-calendar me-2"></i>Fecha de Lanzamiento</label>
                                <input type="date" class="form-control" id="fechaLanzamiento" name="fechaLanzamiento">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check mt-4 pt-2">
                                    <input class="form-check-input" type="checkbox" id="esInstrumental" name="esInstrumental">
                                    <label class="form-check-label" for="esInstrumental">
                                        <i class="fas fa-music me-2"></i>Es Instrumental
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-add" onclick="guardarCancion()">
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
        $(document).ready(function() { cargarCanciones(); });
        
        function cargarCanciones() {
            tabla = $('#tablaCanciones').DataTable({
                destroy: true,
                ajax: { url: '../controllers/CancionController.php?action=read', dataSrc: '' },
                columns: [
                    { data: 'idCancion' },
                    { data: 'titulo' },
                    { data: 'duracion' },
                    { data: 'interprete_nombre', defaultContent: 'Sin intérprete' },
                    { data: 'album_titulo', defaultContent: 'Sin álbum' },
                    { data: 'genero_nombre', defaultContent: 'Sin género' },
                    {
                        data: null,
                        render: function(data) {
                            return `
                                <button class="btn-action btn-edit" onclick='editarCancion(${JSON.stringify(data).replace(/'/g, "&apos;")})'>
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button class="btn-action btn-delete" onclick="eliminarCancion(${data.idCancion})">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            `;
                        }
                    }
                ],
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
            });
        }
        
        function nuevoCancion() {
            $('#formCancion')[0].reset();
            $('#action').val('create');
            $('#idCancion').val('');
            $('#modalTitle').text('Nueva Canción');
        }
        
        function editarCancion(cancion) {
            $('#idCancion').val(cancion.idCancion);
            $('#titulo').val(cancion.titulo);
            $('#duracion').val(cancion.duracion);
            $('#tempoBPM').val(cancion.tempoBPM);
            $('#idioma').val(cancion.idioma);
            $('#esInstrumental').prop('checked', cancion.esInstrumental == 1);
            $('#fechaLanzamiento').val(cancion.fechaLanzamiento);
            $('#idAlbumOriginal').val(cancion.idAlbumOriginal);
            $('#idGenero').val(cancion.idGenero);
            $('#idInterpretePrincipal').val(cancion.idInterpretePrincipal);
            $('#action').val('update');
            $('#modalTitle').text('Editar Canción');
            $('#modalCancion').modal('show');
        }
        
        function guardarCancion() {
            const formData = new FormData($('#formCancion')[0]);
            Swal.fire({ title: 'Guardando...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
            
            fetch('../controllers/CancionController.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({ icon: 'success', title: '¡Éxito!', text: data.message, timer: 1500, showConfirmButton: false });
                    $('#modalCancion').modal('hide');
                    cargarCanciones();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                }
            });
        }
        
        function eliminarCancion(id) {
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
                    formData.append('idCancion', id);
                    
                    fetch('../controllers/CancionController.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({ icon: 'success', title: 'Eliminado', text: data.message, timer: 1500, showConfirmButton: false });
                            cargarCanciones();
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
