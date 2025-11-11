<?php
session_start();

// Manejo de errores mejorado
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    require_once '../models/Usuario.php';

    $database = new Database();
    $db = $database->getConnection();
    
    if(!$db) {
        echo json_encode([
            'success' => false,
            'message' => 'Error de conexión a la base de datos'
        ]);
        exit();
    }
    
    $usuario = new Usuario($db);

    if(isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if($action == 'login') {
            $usuario->email = $_POST['email'];
            $usuario->contraseña = $_POST['password'];
            
            if($usuario->login()) {
                $_SESSION['usuario_id'] = $usuario->idUsuario;
                $_SESSION['usuario_email'] = $usuario->email;
                $_SESSION['usuario_nombre'] = $usuario->nombres . ' ' . $usuario->apellidos;
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Inicio de sesión exitoso'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Email o contraseña incorrectos'
                ]);
            }
        }
        
        if($action == 'logout') {
            session_destroy();
            echo json_encode([
                'success' => true,
                'message' => 'Sesión cerrada exitosamente'
            ]);
        }
        
        if($action == 'register') {
            // Validar que todos los campos estén presentes
            $required_fields = ['email', 'password', 'nombres', 'apellidos', 'sexo', 'fechaNacimiento', 'paisNacimiento', 'paisResidencia', 'idioma'];
            $missing_fields = [];
            
            foreach($required_fields as $field) {
                if(!isset($_POST[$field]) || empty($_POST[$field])) {
                    $missing_fields[] = $field;
                }
            }
            
            if(!empty($missing_fields)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Faltan campos requeridos: ' . implode(', ', $missing_fields)
                ]);
                exit();
            }
            
            // Validar email
            if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'El email no es válido'
                ]);
                exit();
            }
            
            $usuario->email = $_POST['email'];
            $usuario->contraseña = $_POST['password'];
            $usuario->nombres = $_POST['nombres'];
            $usuario->apellidos = $_POST['apellidos'];
            $usuario->sexo = $_POST['sexo'];
            $usuario->fechaNacimiento = $_POST['fechaNacimiento'];
            $usuario->paisNacimiento = $_POST['paisNacimiento'];
            $usuario->paisResidencia = $_POST['paisResidencia'];
            $usuario->idioma = $_POST['idioma'];
            
            if($usuario->create()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuario registrado exitosamente'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al registrar usuario. Es posible que el email ya esté registrado.'
                ]);
            }
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No se recibió ninguna acción'
        ]);
    }
    
} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error del servidor: ' . $e->getMessage()
    ]);
}
?>
