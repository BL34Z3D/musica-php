// ==================== INTÉRPRETES ====================
function createInterpretesView(container) {
    container.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-microphone me-3"></i>Intérpretes</h2>
            <button class="btn btn-primary" onclick="showInterpreteModal()">
                <i class="fas fa-plus me-2"></i>Nuevo Intérprete
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Género Principal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="interpretesBody">
                    <tr><td colspan="5" class="text-center">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    `;
    loadInterpretes();
}

function loadInterpretes() {
    fetch('../controllers/InterpreteController.php?action=read')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('interpretesBody');
            if(data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay intérpretes</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(i => `
                <tr>
                    <td>${i.idInterprete}</td>
                    <td><strong>${i.nombre}</strong></td>
                    <td><span class="badge bg-info">${i.tipoInterprete || 'N/A'}</span></td>
                    <td>${i.genero_nombre || 'N/A'}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editInterprete(${i.idInterprete})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteInterprete(${i.idInterprete}, '${i.nombre.replace(/'/g, "\\'")}')"> <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('interpretesBody').innerHTML = 
                '<tr><td colspan="5" class="text-center text-danger">Error al cargar intérpretes</td></tr>';
        });
}

function showInterpreteModal(id = null) {
    Swal.fire({
        title: id ? 'Editar Intérprete' : 'Nuevo Intérprete',
        html: `
            <form id="interpreteForm" class="text-start">
                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombreInterprete" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipo de Intérprete</label>
                    <select class="form-select" id="tipoInterprete">
                        <option value="Solista">Solista</option>
                        <option value="Banda">Banda</option>
                        <option value="Grupo">Grupo</option>
                        <option value="Dúo">Dúo</option>
                        <option value="Orquesta">Orquesta</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Año Lanzamiento</label>
                        <input type="number" class="form-control" id="añoLanzamiento" min="1900" max="2099">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Año Retiro</label>
                        <input type="number" class="form-control" id="añoRetiro" min="1900" max="2099">
                    </div>
                </div>
                <div id="generoSelectContainer">
                    <div class="spinner-border spinner-border-sm" role="status"></div>
                    Cargando géneros...
                </div>
            </form>
        `,
        width: '500px',
        showCancelButton: true,
        confirmButtonText: 'Guardar',
        didOpen: () => {
            loadInterpreteSelects(id);
        },
        preConfirm: () => {
            const nombre = document.getElementById('nombreInterprete').value.trim();
            if(!nombre) {
                Swal.showValidationMessage('El nombre es requerido');
                return false;
            }
            
            const formData = new FormData();
            if(id) formData.append('idInterprete', id);
            formData.append('nombre', nombre);
            formData.append('tipoInterprete', document.getElementById('tipoInterprete').value);
            formData.append('añoLanzamiento', document.getElementById('añoLanzamiento').value || '');
            formData.append('añoRetiro', document.getElementById('añoRetiro').value || '');
            formData.append('idGeneroPrincipal', document.getElementById('idGeneroPrincipal').value || '');
            
            const action = id ? 'update' : 'create';
            
            return fetch(`../controllers/InterpreteController.php?action=${action}`, {
                method: 'POST',
                body: formData
            })
            .then(r => {
                if(!r.ok) throw new Error('Error del servidor');
                return r.json();
            })
            .then(data => {
                if(data.success) {
                    Swal.fire('¡Éxito!', data.message, 'success');
                    loadInterpretes();
                    return true;
                } else {
                    Swal.showValidationMessage(data.message);
                    return false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.showValidationMessage('Error: ' + error.message);
                return false;
            });
        }
    });
}

function loadInterpreteSelects(interpreteId = null) {
    Promise.all([
        fetch('../controllers/GeneroController.php?action=read').then(r => r.json()),
        interpreteId ? fetch(`../controllers/InterpreteController.php?action=readOne&id=${interpreteId}`).then(r => r.json()) : Promise.resolve(null)
    ]).then(([generos, interpreteData]) => {
        document.getElementById('generoSelectContainer').innerHTML = `
            <div class="mb-3">
                <label class="form-label">Género Principal</label>
                <select class="form-select" id="idGeneroPrincipal">
                    <option value="">Seleccionar...</option>
                    ${generos.map(g => `<option value="${g.idGenero}">${g.nombre}</option>`).join('')}
                </select>
            </div>
        `;
        
        if(interpreteData) {
            document.getElementById('nombreInterprete').value = interpreteData.nombre;
            document.getElementById('tipoInterprete').value = interpreteData.tipoInterprete || 'Solista';
            document.getElementById('añoLanzamiento').value = interpreteData.añoLanzamiento || '';
            document.getElementById('añoRetiro').value = interpreteData.añoRetiro || '';
            document.getElementById('idGeneroPrincipal').value = interpreteData.idGeneroPrincipal || '';
        }
    }).catch(error => {
        document.getElementById('generoSelectContainer').innerHTML = 
            '<div class="alert alert-danger">Error al cargar géneros</div>';
    });
}

function editInterprete(id) {
    showInterpreteModal(id);
}

function deleteInterprete(id, nombre) {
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
            fetch('../controllers/InterpreteController.php?action=delete', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Eliminado', data.message, 'success');
                    loadInterpretes();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    });
}

// ==================== ÁLBUMES ====================
function createAlbumesView(container) {
    container.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-compact-disc me-3"></i>Álbumes</h2>
            <button class="btn btn-primary" onclick="showAlbumModal()">
                <i class="fas fa-plus me-2"></i>Nuevo Álbum
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Año</th>
                        <th>Intérprete</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="albumesBody">
                    <tr><td colspan="5" class="text-center">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    `;
    loadAlbumes();
}

function loadAlbumes() {
    fetch('../controllers/AlbumController.php?action=read')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('albumesBody');
            if(data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay álbumes</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(a => `
                <tr>
                    <td>${a.idAlbum}</td>
                    <td><strong>${a.titulo}</strong></td>
                    <td>${a.añoLanzamiento || 'N/A'}</td>
                    <td>${a.interprete_nombre || 'N/A'}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editAlbum(${a.idAlbum})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteAlbum(${a.idAlbum}, '${a.titulo}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        });
}

function showAlbumModal(id = null) {
    Swal.fire({
        title: id ? 'Editar Álbum' : 'Nuevo Álbum',
        html: `
            <form id="albumForm" class="text-start">
                <div class="mb-3">
                    <label class="form-label">Título *</label>
                    <input type="text" class="form-control" id="tituloAlbum" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Año de Lanzamiento</label>
                    <input type="number" class="form-control" id="añoLanzamiento" min="1900" max="2099">
                </div>
                <div id="albumSelectContainer">
                    <div class="spinner-border" role="status"></div>
                    Cargando...
                </div>
            </form>
        `,
        width: '500px',
        showCancelButton: true,
        confirmButtonText: 'Guardar',
        didOpen: () => {
            loadAlbumSelects(id);
        },
        preConfirm: () => {
            const formData = new FormData();
            if(id) formData.append('idAlbum', id);
            formData.append('titulo', document.getElementById('tituloAlbum').value);
            formData.append('añoLanzamiento', document.getElementById('añoLanzamiento').value);
            formData.append('idInterprete', document.getElementById('idInterpreteAlbum').value);
            
            const action = id ? 'update' : 'create';
            
            return fetch(`../controllers/AlbumController.php?action=${action}`, {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Éxito', data.message, 'success');
                    loadAlbumes();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    });
}

function loadAlbumSelects(albumId = null) {
    Promise.all([
        fetch('../controllers/InterpreteController.php?action=read').then(r => r.json()),
        albumId ? fetch(`../controllers/AlbumController.php?action=readOne&id=${albumId}`).then(r => r.json()) : Promise.resolve(null)
    ]).then(([interpretes, albumData]) => {
        document.getElementById('albumSelectContainer').innerHTML = `
            <div class="mb-3">
                <label class="form-label">Intérprete</label>
                <select class="form-select" id="idInterpreteAlbum">
                    <option value="">Seleccionar...</option>
                    ${interpretes.map(i => `<option value="${i.idInterprete}">${i.nombre}</option>`).join('')}
                </select>
            </div>
        `;
        
        if(albumData) {
            document.getElementById('tituloAlbum').value = albumData.titulo;
            document.getElementById('añoLanzamiento').value = albumData.añoLanzamiento || '';
            document.getElementById('idInterpreteAlbum').value = albumData.idInterprete || '';
        }
    });
}

function editAlbum(id) {
    showAlbumModal(id);
}

function deleteAlbum(id, titulo) {
    Swal.fire({
        title: '¿Eliminar?',
        text: `¿Eliminar "${titulo}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            fetch('../controllers/AlbumController.php?action=delete', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Eliminado', data.message, 'success');
                    loadAlbumes();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    });
}

// ==================== USUARIOS ====================
function createUsuariosView(container) {
    container.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users me-3"></i>Usuarios</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody id="usuariosBody">
                    <tr><td colspan="5" class="text-center">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    `;
    loadUsuarios();
}

function loadUsuarios() {
    fetch('../controllers/UsuarioController.php?action=read')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('usuariosBody');
            if(data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay usuarios</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(u => `
                <tr>
                    <td>${u.idUsuario}</td>
                    <td>${u.email}</td>
                    <td>${u.nombres} ${u.apellidos}</td>
                    <td>${u.paisResidencia || 'N/A'}</td>
                    <td>${u.fechaRegistro}</td>
                </tr>
            `).join('');
        });
}

// ==================== CALIFICACIONES ====================
function createCalificacionesView(container) {
    container.innerHTML = '<h2><i class="fas fa-star me-3"></i>Calificaciones</h2><p class="text-muted">Módulo en desarrollo...</p>';
}

// ==================== REPRODUCCIONES ====================
function createReproduccionesView(container) {
    container.innerHTML = '<h2><i class="fas fa-play-circle me-3"></i>Reproducciones</h2><p class="text-muted">Módulo en desarrollo...</p>';
}
