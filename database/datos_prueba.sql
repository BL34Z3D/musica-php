-- Datos de prueba para Music DB2

-- Insertar Géneros
INSERT INTO Generos (nombre, descripcion) VALUES
('Rock', 'Género musical caracterizado por el uso de guitarras eléctricas'),
('Pop', 'Música popular contemporánea'),
('Jazz', 'Género musical nacido en comunidades afroamericanas'),
('Reggaeton', 'Género musical de origen latino'),
('Salsa', 'Género musical caribeño');

-- Insertar Intérpretes
INSERT INTO Interpretes (nombre, añoLanzamiento, añoRetiro, tipoInterprete, idGeneroPrincipal) VALUES
('The Beatles', 1960, 1970, 'Banda', 1),
('Michael Jackson', 1964, 2009, 'Solista', 2),
('Queen', 1970, NULL, 'Banda', 1),
('Daddy Yankee', 1994, NULL, 'Solista', 4),
('Marc Anthony', 1988, NULL, 'Solista', 5);

-- Insertar Álbumes
INSERT INTO Albumes (titulo, selloDiscografico, fechaLanzamiento, idGeneroPrincipal) VALUES
('Abbey Road', 'Apple Records', '1969-09-26', 1),
('Thriller', 'Epic Records', '1982-11-30', 2),
('A Night at the Opera', 'EMI', '1975-11-21', 1),
('Barrio Fino', 'El Cartel Records', '2004-07-13', 4),
('Contra La Corriente', 'RMM Records', '1997-10-21', 5);

-- Insertar Canciones
INSERT INTO Canciones (titulo, duracion, tempoBPM, idioma, esInstrumental, fechaLanzamiento, idAlbumOriginal, idGenero, idInterpretePrincipal) VALUES
('Come Together', '00:04:20', 82, 'Inglés', FALSE, '1969-09-26', 1, 1, 1),
('Billie Jean', '00:04:54', 117, 'Inglés', FALSE, '1982-11-30', 2, 2, 2),
('Bohemian Rhapsody', '00:05:55', 72, 'Inglés', FALSE, '1975-10-31', 3, 1, 3),
('Gasolina', '00:03:13', 95, 'Español', FALSE, '2004-07-13', 4, 4, 4),
('Vivir Mi Vida', '00:04:03', 98, 'Español', FALSE, '2013-07-15', NULL, 5, 5);

-- Insertar Usuario de prueba (password: admin123)
INSERT INTO Usuarios (email, contraseña, nombres, apellidos, sexo, fechaNacimiento, paisNacimiento, paisResidencia, idioma) VALUES
('admin@musicdb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Sistema', 'Otro', '1990-01-01', 'México', 'México', 'Español');

-- Insertar Calificaciones de prueba
INSERT INTO Calificaciones (idUsuario, idCancion, calificacion, comentario, fechaCalificacion, horaCalificacion) VALUES
(1, 1, 5.0, 'Obra maestra del rock', '2024-01-15', '14:30:00'),
(1, 2, 4.5, 'Canción icónica de MJ', '2024-01-16', '16:45:00'),
(1, 3, 5.0, 'La mejor canción de todos los tiempos', '2024-01-17', '10:20:00');

-- Insertar Reproducciones de prueba
INSERT INTO Reproducciones (idUsuario, idCancion, fechaReproduccion, horaReproduccion, segundosReproducidos) VALUES
(1, 1, '2024-01-15', '14:30:00', 260),
(1, 2, '2024-01-16', '16:45:00', 294),
(1, 3, '2024-01-17', '10:20:00', 355),
(1, 4, '2024-01-18', '12:15:00', 193),
(1, 5, '2024-01-19', '18:30:00', 243);
