-- Script para crear usuario administrador
-- Email: admin@musicdb.com
-- Contraseña: admin123

USE music_db2;

-- Insertar usuario administrador
-- La contraseña 'admin123' está hasheada con bcrypt
INSERT INTO Usuarios (email, contraseña, nombres, apellidos, sexo, fechaNacimiento, paisNacimiento, paisResidencia, idioma) 
VALUES (
    'admin@musicdb.com', 
    '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpxVWq6aXpXRj.LhYp9vTw4wPPNaQqy',
    'Administrador', 
    'Sistema', 
    'Otro', 
    '1990-01-01', 
    'México', 
    'México', 
    'Español'
);

-- Verificar que se insertó correctamente
SELECT idUsuario, email, nombres, apellidos, fechaRegistro 
FROM Usuarios 
WHERE email = 'admin@musicdb.com';
