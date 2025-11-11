$(document).ready(function() {
    // Load home section by default
    loadSection('home');
    
    // Sidebar navigation
    $('.sidebar-item').on('click', function(e) {
        e.preventDefault();
        $('.sidebar-item').removeClass('active');
        $(this).addClass('active');
        const section = $(this).data('section');
        loadSection(section);
    });
});

function loadSection(section) {
    const contentContainer = $('#content-container');
    
    switch(section) {
        case 'home':
            loadHome();
            break;
        case 'generos':
            loadGeneros();
            break;
        case 'interpretes':
            loadInterpretes();
            break;
        case 'albumes':
            loadAlbumes();
            break;
        case 'canciones':
            loadCanciones();
            break;
        case 'usuarios':
            loadUsuarios();
            break;
        case 'calificaciones':
            loadCalificaciones();
            break;
        case 'reproducciones':
            loadReproducciones();
            break;
    }
}

function loadHome() {
    const html = `
        <div class="fade-in">
            <h1 class="mb-4"><i class="fas fa-home me-2"></i>Panel de Control</h1>
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <i class="fas fa-guitar stat-icon"></i>
                        <div class="stat-number" id="totalGeneros">0</div>
                        <div class="stat-label" style="color: white;">Géneros</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                        <i class="fas fa-microphone stat-icon"></i>
                        <div class="stat-number" id="totalInterpretes">0</div>
                        <div class="stat-label" style="color: white;">Intérpretes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                        <i class="fas fa-compact-disc stat-icon"></i>
                        <div class="stat-number" id="totalAlbumes">0</div>
                        <div class="stat-label" style="color: white;">Álbumes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card text-center" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                        <i class="fas fa-music stat-icon"></i>
                        <div class="stat-number" id="totalCanciones">0</div>
                        <div class="stat-label" style="color: white;">Canciones</div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card-custom">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-chart-line me-2"></i>Actividad Reciente</h5>
                            <p class="text-muted">Visualiza las últimas actividades del sistema</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-star me-2"></i>Calificaciones Populares</h5>
                            <p class="text-muted">Canciones mejor calificadas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    $('#content-container').html(html);
    
    // Load statistics
    loadStatistics();
}

function loadStatistics() {
    $.ajax({
        url: '../controllers/GeneroController.php?action=read',
        method: 'GET',
        success: function(response) {
            const data = JSON.parse(response);
            $('#totalGeneros').text(data.length);
        }
    });
    
    $.ajax({
        url: '../controllers/InterpreteController.php?action=read',
        method: 'GET',
        success: function(response) {
            const data = JSON.parse(response);
            $('#totalInterpretes').text(data.length);
        }
    });
    
    $.ajax({
        url: '../controllers/AlbumController.php?action=read',
        method: 'GET',
        success: function(response) {
            const data = JSON.parse(response);
            $('#totalAlbumes').text(data.length);
        }
    });
    
    $.ajax({
        url: '../controllers/CancionController.php?action=read',
        method: 'GET',
        success: function(response) {
            const data = JSON.parse(response);
            $('#totalCanciones').text(data.length);
        }
    });
}

function loadGeneros() {
    $.ajax({
        url: '../controllers/GeneroController.php?action=read',
        method: 'GET',
        success: function(response) {
            const generos = JSON.parse(response);
            displayGeneros(generos);
        }
    });
}

function displayGeneros(generos) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-guitar me-2"></i>Géneros Musicales</h1>
                <button class="btn btn-primary btn-custom" onclick="showGeneroModal()">
                    <i class="fas fa-plus me-2"></i>Nuevo Género
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
    `;
    
    generos.forEach(genero => {
        html += `
            <tr>
                <td>${genero.idGenero}</td>
                <td><strong>${genero.nombre}</strong></td>
                <td>${genero.descripcion || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editGenero(${genero.idGenero})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteGenero(${genero.idGenero})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#content-container').html(html);
}

function showGeneroModal(id = null) {
    const isEdit = id !== null;
    const title = isEdit ? 'Editar Género' : 'Nuevo Género';
    
    Swal.fire({
        title: title,
        html: `
            <form id="generoForm">
                <input type="hidden" id="generoId" value="${id || ''}">
                <div class="mb-3">
                    <input type="text" class="form-control" id="generoNombre" placeholder="Nombre del género" required>
                </div>
                <div class="mb-3">
                    <textarea class="form-control" id="generoDescripcion" rows="3" placeholder="Descripción"></textarea>
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: isEdit ? 'Actualizar' : 'Crear',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
            const nombre = $('#generoNombre').val();
            const descripcion = $('#generoDescripcion').val();
            
            if(!nombre) {
                Swal.showValidationMessage('El nombre es requerido');
                return false;
            }
            
            return { nombre, descripcion };
        }
    }).then((result) => {
        if(result.isConfirmed) {
            saveGenero(id, result.value);
        }
    });
    
    if(isEdit) {
        loadGeneroData(id);
    }
}

function loadGeneroData(id) {
    $.ajax({
        url: `../controllers/GeneroController.php?action=readOne&id=${id}`,
        method: 'GET',
        success: function(response) {
            const genero = JSON.parse(response);
            $('#generoNombre').val(genero.nombre);
            $('#generoDescripcion').val(genero.descripcion);
        }
    });
}

function saveGenero(id, data) {
    const action = id ? 'update' : 'create';
    const formData = new FormData();
    
    if(id) formData.append('idGenero', id);
    formData.append('nombre', data.nombre);
    formData.append('descripcion', data.descripcion);
    
    $.ajax({
        url: `../controllers/GeneroController.php?action=${action}`,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const result = JSON.parse(response);
            if(result.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: result.message,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    loadGeneros();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        }
    });
}

function editGenero(id) {
    showGeneroModal(id);
}

function deleteGenero(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción no se puede revertir",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            
            $.ajax({
                url: '../controllers/GeneroController.php?action=delete',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    const result = JSON.parse(response);
                    if(result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminado!',
                            text: result.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            loadGeneros();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                }
            });
        }
    });
}

// INTERPRETES FUNCTIONS
function loadInterpretes() {
    $.ajax({
        url: '../controllers/InterpreteController.php?action=read',
        method: 'GET',
        success: function(response) {
            const interpretes = JSON.parse(response);
            displayInterpretes(interpretes);
        }
    });
}

function displayInterpretes(interpretes) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-microphone me-2"></i>Intérpretes</h1>
                <button class="btn btn-primary btn-custom" onclick="showInterpreteModal()">
                    <i class="fas fa-plus me-2"></i>Nuevo Intérprete
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Tipo</th>
                                    <th>Año Lanzamiento</th>
                                    <th>Género</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
    `;
    
    interpretes.forEach(interprete => {
        html += `
            <tr>
                <td>${interprete.idInterprete}</td>
                <td><strong>${interprete.nombre}</strong></td>
                <td><span class="badge bg-info">${interprete.tipoInterprete}</span></td>
                <td>${interprete.añoLanzamiento || 'N/A'}</td>
                <td>${interprete.genero_nombre || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editInterprete(${interprete.idInterprete})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteInterprete(${interprete.idInterprete})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#content-container').html(html);
}

function showInterpreteModal(id = null) {
    const isEdit = id !== null;
    const title = isEdit ? 'Editar Intérprete' : 'Nuevo Intérprete';
    
    // Load generos for select
    $.ajax({
        url: '../controllers/GeneroController.php?action=read',
        method: 'GET',
        success: function(response) {
            const generos = JSON.parse(response);
            let generoOptions = '<option value="">Seleccionar género</option>';
            generos.forEach(genero => {
                generoOptions += `<option value="${genero.idGenero}">${genero.nombre}</option>`;
            });
            
            Swal.fire({
                title: title,
                html: `
                    <form id="interpreteForm">
                        <input type="hidden" id="interpreteId" value="${id || ''}">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="interpreteNombre" placeholder="Nombre" required>
                        </div>
                        <div class="mb-3">
                            <select class="form-control" id="interpreteTipo">
                                <option value="Solista">Solista</option>
                                <option value="Banda">Banda</option>
                                <option value="Dúo">Dúo</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <input type="number" class="form-control" id="interpreteAñoLanzamiento" placeholder="Año de lanzamiento" min="1900" max="2099">
                        </div>
                        <div class="mb-3">
                            <input type="number" class="form-control" id="interpreteAñoRetiro" placeholder="Año de retiro (opcional)" min="1900" max="2099">
                        </div>
                        <div class="mb-3">
                            <select class="form-control" id="interpreteGenero">
                                ${generoOptions}
                            </select>
                        </div>
                    </form>
                `,
                showCancelButton: true,
                confirmButtonText: isEdit ? 'Actualizar' : 'Crear',
                cancelButtonText: 'Cancelar',
                width: '600px',
                preConfirm: () => {
                    const nombre = $('#interpreteNombre').val();
                    const tipo = $('#interpreteTipo').val();
                    const añoLanzamiento = $('#interpreteAñoLanzamiento').val();
                    const añoRetiro = $('#interpreteAñoRetiro').val();
                    const genero = $('#interpreteGenero').val();
                    
                    if(!nombre) {
                        Swal.showValidationMessage('El nombre es requerido');
                        return false;
                    }
                    
                    return { nombre, tipo, añoLanzamiento, añoRetiro, genero };
                }
            }).then((result) => {
                if(result.isConfirmed) {
                    saveInterprete(id, result.value);
                }
            });
            
            if(isEdit) {
                loadInterpreteData(id);
            }
        }
    });
}

function loadInterpreteData(id) {
    $.ajax({
        url: `../controllers/InterpreteController.php?action=readOne&id=${id}`,
        method: 'GET',
        success: function(response) {
            const interprete = JSON.parse(response);
            $('#interpreteNombre').val(interprete.nombre);
            $('#interpreteTipo').val(interprete.tipoInterprete);
            $('#interpreteAñoLanzamiento').val(interprete.añoLanzamiento);
            $('#interpreteAñoRetiro').val(interprete.añoRetiro);
            $('#interpreteGenero').val(interprete.idGeneroPrincipal);
        }
    });
}

function saveInterprete(id, data) {
    const action = id ? 'update' : 'create';
    const formData = new FormData();
    
    if(id) formData.append('idInterprete', id);
    formData.append('nombre', data.nombre);
    formData.append('tipoInterprete', data.tipo);
    formData.append('añoLanzamiento', data.añoLanzamiento);
    formData.append('añoRetiro', data.añoRetiro);
    formData.append('idGeneroPrincipal', data.genero);
    
    $.ajax({
        url: `../controllers/InterpreteController.php?action=${action}`,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const result = JSON.parse(response);
            if(result.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: result.message,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    loadInterpretes();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        }
    });
}

function editInterprete(id) {
    showInterpreteModal(id);
}

function deleteInterprete(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción no se puede revertir",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            
            $.ajax({
                url: '../controllers/InterpreteController.php?action=delete',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    const result = JSON.parse(response);
                    if(result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminado!',
                            text: result.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            loadInterpretes();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                }
            });
        }
    });
}
