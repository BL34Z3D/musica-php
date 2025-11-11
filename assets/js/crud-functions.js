// ALBUMES FUNCTIONS
function loadAlbumes() {
    $.ajax({
        url: '../controllers/AlbumController.php?action=read',
        method: 'GET',
        success: function(response) {
            const albumes = JSON.parse(response);
            displayAlbumes(albumes);
        }
    });
}

function displayAlbumes(albumes) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-compact-disc me-2"></i>Álbumes</h1>
                <button class="btn btn-primary btn-custom" onclick="showAlbumModal()">
                    <i class="fas fa-plus me-2"></i>Nuevo Álbum
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Sello Discográfico</th>
                                    <th>Fecha Lanzamiento</th>
                                    <th>Género</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
    `;
    
    albumes.forEach(album => {
        html += `
            <tr>
                <td>${album.idAlbum}</td>
                <td><strong>${album.titulo}</strong></td>
                <td>${album.selloDiscografico || 'N/A'}</td>
                <td>${album.fechaLanzamiento || 'N/A'}</td>
                <td>${album.genero_nombre || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editAlbum(${album.idAlbum})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteAlbum(${album.idAlbum})">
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

function showAlbumModal(id = null) {
    const isEdit = id !== null;
    const title = isEdit ? 'Editar Álbum' : 'Nuevo Álbum';
    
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
                    <form id="albumForm">
                        <input type="hidden" id="albumId" value="${id || ''}">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="albumTitulo" placeholder="Título del álbum" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="albumSello" placeholder="Sello discográfico">
                        </div>
                        <div class="mb-3">
                            <input type="date" class="form-control" id="albumFecha">
                        </div>
                        <div class="mb-3">
                            <select class="form-control" id="albumGenero">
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
                    const titulo = $('#albumTitulo').val();
                    const sello = $('#albumSello').val();
                    const fecha = $('#albumFecha').val();
                    const genero = $('#albumGenero').val();
                    
                    if(!titulo) {
                        Swal.showValidationMessage('El título es requerido');
                        return false;
                    }
                    
                    return { titulo, sello, fecha, genero };
                }
            }).then((result) => {
                if(result.isConfirmed) {
                    saveAlbum(id, result.value);
                }
            });
            
            if(isEdit) {
                loadAlbumData(id);
            }
        }
    });
}

function loadAlbumData(id) {
    $.ajax({
        url: `../controllers/AlbumController.php?action=readOne&id=${id}`,
        method: 'GET',
        success: function(response) {
            const album = JSON.parse(response);
            $('#albumTitulo').val(album.titulo);
            $('#albumSello').val(album.selloDiscografico);
            $('#albumFecha').val(album.fechaLanzamiento);
            $('#albumGenero').val(album.idGeneroPrincipal);
        }
    });
}

function saveAlbum(id, data) {
    const action = id ? 'update' : 'create';
    const formData = new FormData();
    
    if(id) formData.append('idAlbum', id);
    formData.append('titulo', data.titulo);
    formData.append('selloDiscografico', data.sello);
    formData.append('fechaLanzamiento', data.fecha);
    formData.append('idGeneroPrincipal', data.genero);
    
    $.ajax({
        url: `../controllers/AlbumController.php?action=${action}`,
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
                    loadAlbumes();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        }
    });
}

function editAlbum(id) {
    showAlbumModal(id);
}

function deleteAlbum(id) {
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
                url: '../controllers/AlbumController.php?action=delete',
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
                            loadAlbumes();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                }
            });
        }
    });
}

// CANCIONES FUNCTIONS
function loadCanciones() {
    $.ajax({
        url: '../controllers/CancionController.php?action=read',
        method: 'GET',
        success: function(response) {
            const canciones = JSON.parse(response);
            displayCanciones(canciones);
        }
    });
}

function displayCanciones(canciones) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-music me-2"></i>Canciones</h1>
                <button class="btn btn-primary btn-custom" onclick="showCancionModal()">
                    <i class="fas fa-plus me-2"></i>Nueva Canción
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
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
                            <tbody>
    `;
    
    canciones.forEach(cancion => {
        html += `
            <tr>
                <td>${cancion.idCancion}</td>
                <td><strong>${cancion.titulo}</strong></td>
                <td>${cancion.duracion || 'N/A'}</td>
                <td>${cancion.interprete_nombre || 'N/A'}</td>
                <td>${cancion.album_titulo || 'N/A'}</td>
                <td>${cancion.genero_nombre || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editCancion(${cancion.idCancion})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteCancion(${cancion.idCancion})">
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

function showCancionModal(id = null) {
    const isEdit = id !== null;
    const title = isEdit ? 'Editar Canción' : 'Nueva Canción';
    
    // Load all necessary data
    Promise.all([
        $.ajax({ url: '../controllers/GeneroController.php?action=read', method: 'GET' }),
        $.ajax({ url: '../controllers/InterpreteController.php?action=read', method: 'GET' }),
        $.ajax({ url: '../controllers/AlbumController.php?action=read', method: 'GET' })
    ]).then(([generosResp, interpretesResp, albumesResp]) => {
        const generos = JSON.parse(generosResp);
        const interpretes = JSON.parse(interpretesResp);
        const albumes = JSON.parse(albumesResp);
        
        let generoOptions = '<option value="">Seleccionar género</option>';
        generos.forEach(genero => {
            generoOptions += `<option value="${genero.idGenero}">${genero.nombre}</option>`;
        });
        
        let interpreteOptions = '<option value="">Seleccionar intérprete</option>';
        interpretes.forEach(interprete => {
            interpreteOptions += `<option value="${interprete.idInterprete}">${interprete.nombre}</option>`;
        });
        
        let albumOptions = '<option value="">Seleccionar álbum</option>';
        albumes.forEach(album => {
            albumOptions += `<option value="${album.idAlbum}">${album.titulo}</option>`;
        });
        
        Swal.fire({
            title: title,
            html: `
                <form id="cancionForm" class="text-start">
                    <input type="hidden" id="cancionId" value="${id || ''}">
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" class="form-control" id="cancionTitulo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duración (HH:MM:SS)</label>
                        <input type="time" class="form-control" id="cancionDuracion" step="1">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempo (BPM)</label>
                            <input type="number" class="form-control" id="cancionTempo" min="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Idioma</label>
                            <input type="text" class="form-control" id="cancionIdioma">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="cancionInstrumental">
                            <label class="form-check-label" for="cancionInstrumental">
                                Es Instrumental
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Lanzamiento</label>
                        <input type="date" class="form-control" id="cancionFecha">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Intérprete</label>
                        <select class="form-control" id="cancionInterprete">
                            ${interpreteOptions}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Álbum</label>
                        <select class="form-control" id="cancionAlbum">
                            ${albumOptions}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Género</label>
                        <select class="form-control" id="cancionGenero">
                            ${generoOptions}
                        </select>
                    </div>
                </form>
            `,
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Actualizar' : 'Crear',
            cancelButtonText: 'Cancelar',
            width: '700px',
            preConfirm: () => {
                const titulo = $('#cancionTitulo').val();
                const duracion = $('#cancionDuracion').val();
                const tempo = $('#cancionTempo').val();
                const idioma = $('#cancionIdioma').val();
                const instrumental = $('#cancionInstrumental').is(':checked');
                const fecha = $('#cancionFecha').val();
                const interprete = $('#cancionInterprete').val();
                const album = $('#cancionAlbum').val();
                const genero = $('#cancionGenero').val();
                
                if(!titulo) {
                    Swal.showValidationMessage('El título es requerido');
                    return false;
                }
                
                return { titulo, duracion, tempo, idioma, instrumental, fecha, interprete, album, genero };
            }
        }).then((result) => {
            if(result.isConfirmed) {
                saveCancion(id, result.value);
            }
        });
        
        if(isEdit) {
            loadCancionData(id);
        }
    });
}

function loadCancionData(id) {
    $.ajax({
        url: `../controllers/CancionController.php?action=readOne&id=${id}`,
        method: 'GET',
        success: function(response) {
            const cancion = JSON.parse(response);
            $('#cancionTitulo').val(cancion.titulo);
            $('#cancionDuracion').val(cancion.duracion);
            $('#cancionTempo').val(cancion.tempoBPM);
            $('#cancionIdioma').val(cancion.idioma);
            $('#cancionInstrumental').prop('checked', cancion.esInstrumental == 1);
            $('#cancionFecha').val(cancion.fechaLanzamiento);
            $('#cancionInterprete').val(cancion.idInterpretePrincipal);
            $('#cancionAlbum').val(cancion.idAlbumOriginal);
            $('#cancionGenero').val(cancion.idGenero);
        }
    });
}

function saveCancion(id, data) {
    const action = id ? 'update' : 'create';
    const formData = new FormData();
    
    if(id) formData.append('idCancion', id);
    formData.append('titulo', data.titulo);
    formData.append('duracion', data.duracion);
    formData.append('tempoBPM', data.tempo);
    formData.append('idioma', data.idioma);
    if(data.instrumental) formData.append('esInstrumental', '1');
    formData.append('fechaLanzamiento', data.fecha);
    formData.append('idInterpretePrincipal', data.interprete);
    formData.append('idAlbumOriginal', data.album);
    formData.append('idGenero', data.genero);
    
    $.ajax({
        url: `../controllers/CancionController.php?action=${action}`,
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
                    loadCanciones();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        }
    });
}

function editCancion(id) {
    showCancionModal(id);
}

function deleteCancion(id) {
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
                url: '../controllers/CancionController.php?action=delete',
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
                            loadCanciones();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                }
            });
        }
    });
}

// USUARIOS FUNCTIONS
function loadUsuarios() {
    $.ajax({
        url: '../controllers/UsuarioController.php?action=read',
        method: 'GET',
        success: function(response) {
            const usuarios = JSON.parse(response);
            displayUsuarios(usuarios);
        }
    });
}

function displayUsuarios(usuarios) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-users me-2"></i>Usuarios</h1>
                <button class="btn btn-primary btn-custom" onclick="showUsuarioModal()">
                    <i class="fas fa-plus me-2"></i>Nuevo Usuario
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Sexo</th>
                                    <th>País</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
    `;
    
    usuarios.forEach(usuario => {
        html += `
            <tr>
                <td>${usuario.idUsuario}</td>
                <td>${usuario.email}</td>
                <td>${usuario.nombres || 'N/A'}</td>
                <td>${usuario.apellidos || 'N/A'}</td>
                <td><span class="badge bg-secondary">${usuario.sexo}</span></td>
                <td>${usuario.paisResidencia || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editUsuario(${usuario.idUsuario})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteUsuario(${usuario.idUsuario})">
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

function showUsuarioModal(id = null) {
    const isEdit = id !== null;
    const title = isEdit ? 'Editar Usuario' : 'Nuevo Usuario';
    
    Swal.fire({
        title: title,
        html: `
            <form id="usuarioForm" class="text-start">
                <input type="hidden" id="usuarioId" value="${id || ''}">
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" class="form-control" id="usuarioEmail" required>
                </div>
                ${!isEdit ? `
                <div class="mb-3">
                    <label class="form-label">Contraseña *</label>
                    <input type="password" class="form-control" id="usuarioPassword" required>
                </div>
                ` : ''}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombres</label>
                        <input type="text" class="form-control" id="usuarioNombres">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellidos</label>
                        <input type="text" class="form-control" id="usuarioApellidos">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-control" id="usuarioSexo">
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" id="usuarioFechaNacimiento">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">País de Nacimiento</label>
                        <input type="text" class="form-control" id="usuarioPaisNacimiento">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">País de Residencia</label>
                        <input type="text" class="form-control" id="usuarioPaisResidencia">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Idioma</label>
                    <input type="text" class="form-control" id="usuarioIdioma">
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: isEdit ? 'Actualizar' : 'Crear',
        cancelButtonText: 'Cancelar',
        width: '700px',
        preConfirm: () => {
            const email = $('#usuarioEmail').val();
            const password = $('#usuarioPassword').val();
            const nombres = $('#usuarioNombres').val();
            const apellidos = $('#usuarioApellidos').val();
            const sexo = $('#usuarioSexo').val();
            const fechaNacimiento = $('#usuarioFechaNacimiento').val();
            const paisNacimiento = $('#usuarioPaisNacimiento').val();
            const paisResidencia = $('#usuarioPaisResidencia').val();
            const idioma = $('#usuarioIdioma').val();
            
            if(!email) {
                Swal.showValidationMessage('El email es requerido');
                return false;
            }
            
            if(!isEdit && !password) {
                Swal.showValidationMessage('La contraseña es requerida');
                return false;
            }
            
            return { email, password, nombres, apellidos, sexo, fechaNacimiento, paisNacimiento, paisResidencia, idioma };
        }
    }).then((result) => {
        if(result.isConfirmed) {
            saveUsuario(id, result.value);
        }
    });
    
    if(isEdit) {
        loadUsuarioData(id);
    }
}

function loadUsuarioData(id) {
    $.ajax({
        url: `../controllers/UsuarioController.php?action=readOne&id=${id}`,
        method: 'GET',
        success: function(response) {
            const usuario = JSON.parse(response);
            $('#usuarioEmail').val(usuario.email);
            $('#usuarioNombres').val(usuario.nombres);
            $('#usuarioApellidos').val(usuario.apellidos);
            $('#usuarioSexo').val(usuario.sexo);
            $('#usuarioFechaNacimiento').val(usuario.fechaNacimiento);
            $('#usuarioPaisNacimiento').val(usuario.paisNacimiento);
            $('#usuarioPaisResidencia').val(usuario.paisResidencia);
            $('#usuarioIdioma').val(usuario.idioma);
        }
    });
}

function saveUsuario(id, data) {
    const action = id ? 'update' : 'create';
    const formData = new FormData();
    
    if(id) formData.append('idUsuario', id);
    formData.append('email', data.email);
    if(!id) formData.append('contraseña', data.password);
    formData.append('nombres', data.nombres);
    formData.append('apellidos', data.apellidos);
    formData.append('sexo', data.sexo);
    formData.append('fechaNacimiento', data.fechaNacimiento);
    formData.append('paisNacimiento', data.paisNacimiento);
    formData.append('paisResidencia', data.paisResidencia);
    formData.append('idioma', data.idioma);
    
    $.ajax({
        url: `../controllers/UsuarioController.php?action=${action}`,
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
                    loadUsuarios();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        }
    });
}

function editUsuario(id) {
    showUsuarioModal(id);
}

function deleteUsuario(id) {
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
                url: '../controllers/UsuarioController.php?action=delete',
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
                            loadUsuarios();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                }
            });
        }
    });
}

// CALIFICACIONES FUNCTIONS
function loadCalificaciones() {
    $.ajax({
        url: '../controllers/CalificacionController.php?action=read',
        method: 'GET',
        success: function(response) {
            const calificaciones = JSON.parse(response);
            displayCalificaciones(calificaciones);
        }
    });
}

function displayCalificaciones(calificaciones) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-star me-2"></i>Calificaciones</h1>
                <button class="btn btn-primary btn-custom" onclick="showCalificacionModal()">
                    <i class="fas fa-plus me-2"></i>Nueva Calificación
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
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
                            <tbody>
    `;
    
    calificaciones.forEach(cal => {
        const estrellas = '⭐'.repeat(Math.floor(cal.calificacion));
        html += `
            <tr>
                <td>${cal.idCalificacion}</td>
                <td>${cal.nombres} ${cal.apellidos}</td>
                <td>${cal.cancion_titulo}</td>
                <td><span class="badge bg-warning">${estrellas} ${cal.calificacion}</span></td>
                <td>${cal.comentario ? cal.comentario.substring(0, 50) + '...' : 'N/A'}</td>
                <td>${cal.fechaCalificacion}</td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editCalificacion(${cal.idCalificacion})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteCalificacion(${cal.idCalificacion})">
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

// REPRODUCCIONES FUNCTIONS
function loadReproducciones() {
    $.ajax({
        url: '../controllers/ReproduccionController.php?action=read',
        method: 'GET',
        success: function(response) {
            const reproducciones = JSON.parse(response);
            displayReproducciones(reproducciones);
        }
    });
}

function displayReproducciones(reproducciones) {
    let html = `
        <div class="fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-play-circle me-2"></i>Reproducciones</h1>
                <button class="btn btn-primary btn-custom" onclick="showReproduccionModal()">
                    <i class="fas fa-plus me-2"></i>Nueva Reproducción
                </button>
            </div>
            <div class="card-custom">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Usuario</th>
                                    <th>Canción</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Segundos</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
    `;
    
    reproducciones.forEach(rep => {
        html += `
            <tr>
                <td>${rep.idReproduccion}</td>
                <td>${rep.nombres} ${rep.apellidos}</td>
                <td>${rep.cancion_titulo}</td>
                <td>${rep.fechaReproduccion}</td>
                <td>${rep.horaReproduccion}</td>
                <td><span class="badge bg-info">${rep.segundosReproducidos}s</span></td>
                <td>
                    <button class="btn btn-sm btn-info action-btn" onclick="editReproduccion(${rep.idReproduccion})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger action-btn" onclick="deleteReproduccion(${rep.idReproduccion})">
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
