<?php
session_start();
require_once '../config/database.php';
require_once '../models/Usuario.php';

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);

$action = $_REQUEST['action'] ?? '';

switch($action) {
    case 'login':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->email = $_POST['email'];
            $usuario->contraseña = $_POST['contraseña'];
            
            if($usuario->login()) {
                $_SESSION['user_id'] = $usuario->idUsuario;
                $_SESSION['user_name'] = $usuario->nombres . ' ' . $usuario->apellidos;
                echo json_encode(['success' => true, 'message' => 'Login exitoso']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas']);
            }
        }
        break;
        
    case 'logout':
        session_destroy();
        header('Location: ../index.php');
        break;
        
    case 'create':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->email = $_POST['email'];
            $usuario->contraseña = $_POST['contraseña'];
            $usuario->nombres = $_POST['nombres'];
            $usuario->apellidos = $_POST['apellidos'];
            $usuario->sexo = $_POST['sexo'];
            $usuario->fechaNacimiento = $_POST['fechaNacimiento'];
            $usuario->paisNacimiento = $_POST['paisNacimiento'];
            $usuario->paisResidencia = $_POST['paisResidencia'];
            $usuario->idioma = $_POST['idioma'];
            
            if($usuario->create()) {
                echo json_encode(['success' => true, 'message' => 'Usuario creado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear usuario']);
            }
        }
        break;
        
    case 'read':
        $stmt = $usuario->read();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($usuarios);
        break;
        
    case 'readOne':
        $usuario->idUsuario = isset($_GET['id']) ? $_GET['id'] : die();
        if($usuario->readOne()) {
            $usuario_arr = array(
                "idUsuario" => $usuario->idUsuario,
                "email" => $usuario->email,
                "nombres" => $usuario->nombres,
                "apellidos" => $usuario->apellidos,
                "sexo" => $usuario->sexo,
                "fechaNacimiento" => $usuario->fechaNacimiento,
                "paisNacimiento" => $usuario->paisNacimiento,
                "paisResidencia" => $usuario->paisResidencia,
                "idioma" => $usuario->idioma,
                "fechaRegistro" => $usuario->fechaRegistro
            );
            echo json_encode($usuario_arr);
        } else {
            echo json_encode(['message' => 'Usuario no encontrado']);
        }
        break;
        
    case 'update':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->idUsuario = $_POST['idUsuario'];
            $usuario->email = $_POST['email'];
            $usuario->nombres = $_POST['nombres'];
            $usuario->apellidos = $_POST['apellidos'];
            $usuario->sexo = $_POST['sexo'];
            $usuario->fechaNacimiento = $_POST['fechaNacimiento'];
            $usuario->paisNacimiento = $_POST['paisNacimiento'];
            $usuario->paisResidencia = $_POST['paisResidencia'];
            $usuario->idioma = $_POST['idioma'];
            
            if($usuario->update()) {
                echo json_encode(['success' => true, 'message' => 'Usuario actualizado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar usuario']);
            }
        }
        break;
        
    case 'delete':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->idUsuario = $_POST['id'];
            
            if($usuario->delete()) {
                echo json_encode(['success' => true, 'message' => 'Usuario eliminado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar usuario']);
            }
        }
        break;
        
    default:
        echo json_encode(['message' => 'Acción no válida']);
        break;
}
?>
