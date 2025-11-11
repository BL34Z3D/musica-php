-- Script para insertar datos de prueba en music_db2
USE music_db2;

-- Insertar un usuario administrador (contraseña: admin123)
INSERT INTO Usuarios (email, contraseña, nombres, apellidos, sexo, fechaNacimiento, paisNacimiento, paisResidencia, idioma) 
VALUES ('admin@musicdb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 'Sistema', 'Otro', '1990-01-01', 'México', 'México', 'Español');

-- Insertar géneros musicales
INSERT INTO Generos (nombre, descripcion) VALUES 
('Rock', 'Género musical caracterizado por guitarras eléctricas y ritmos enérgicos'),
('Pop', 'Música popular orientada a las masas'),
('Jazz', 'Género musical con improvisación y ritmos complejos'),
('Clásica', 'Música culta de tradición europea'),
('Electrónica', 'Música producida con instrumentos y tecnología electrónica'),
('Reggaeton', 'Género urbano latino con influencias caribeñas'),
('Salsa', 'Género de música y baile latino'),
('Rock Alternativo', 'Variante del rock con sonidos experimentales');

-- Insertar intérpretes
INSERT INTO Interpretes (nombre, añoLanzamiento, añoRetiro, tipoInterprete, idGeneroPrincipal) VALUES 
('The Beatles', 1960, 1970, 'Banda', 1),
('Queen', 1970, NULL, 'Banda', 1),
('Michael Jackson', 1964, 2009, 'Solista', 2),
('Madonna', 1979, NULL, 'Solista', 2),
('Miles Davis', 1944, 1991, 'Solista', 3),
('Daft Punk', 1993, 2021, 'Dúo', 5),
('Bad Bunny', 2016, NULL, 'Solista', 6);

-- Insertar álbumes
INSERT INTO Albumes (titulo, selloDiscografico, fechaLanzamiento, idGeneroPrincipal) VALUES 
('Abbey Road', 'Apple Records', '1969-09-26', 1),
('A Night at the Opera', 'EMI', '1975-11-21', 1),
('Thriller', 'Epic Records', '1982-11-30', 2),
('Like a Prayer', 'Sire Records', '1989-03-21', 2),
('Kind of Blue', 'Columbia Records', '1959-08-17', 3),
('Random Access Memories', 'Columbia Records', '2013-05-17', 5),
('Un Verano Sin Ti', 'Rimas Entertainment', '2022-05-06', 6);

-- Insertar canciones
INSERT INTO Canciones (titulo, duracion, tempoBPM, idioma, esInstrumental, fechaLanzamiento, idAlbumOriginal, idGenero, idInterpretePrincipal) VALUES 
('Come Together', '00:04:20', 82, 'Inglés', 0, '1969-09-26', 1, 1, 1),
('Bohemian Rhapsody', '00:05:55', 72, 'Inglés', 0, '1975-10-31', 2, 1, 2),
('Billie Jean', '00:04:54', 117, 'Inglés', 0, '1983-01-02', 3, 2, 3),
('Like a Prayer', '00:05:43', 112, 'Inglés', 0, '1989-03-03', 4, 2, 4),
('So What', '00:09:22', 138, 'Instrumental', 1, '1959-08-17', 5, 3, 5),
('Get Lucky', '00:06:09', 116, 'Inglés', 0, '2013-04-19', 6, 5, 6),
('Tití Me Preguntó', '00:04:03', 112, 'Español', 0, '2022-05-06', 7, 6, 7);

-- Nota: La contraseña para el usuario admin@musicdb.com es: admin123
-- Puedes iniciar sesión con este usuario después de configurar la aplicación
