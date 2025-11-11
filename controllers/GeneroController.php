<?php
// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    require_once '../models/Genero.php';

    $database = new Database();
    $db = $database->getConnection();
    $genero = new Genero($db);

    $action = $_REQUEST['action'] ?? '';
    
    // Log para debugging
    error_log("GeneroController - Action recibida: " . $action);
    error_log("GeneroController - GET: " . print_r($_GET, true));
    error_log("GeneroController - POST: " . print_r($_POST, true));

    switch($action) {
    case 'create':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!isset($_POST['nombre']) || empty($_POST['nombre'])) {
                echo json_encode(['success' => false, 'message' => 'El nombre es requerido']);
                exit;
            }
            
            $genero->nombre = trim($_POST['nombre']);
            $genero->descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : null;

            if($genero->create()) {
                echo json_encode(['success' => true, 'message' => 'Género creado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear género en la base de datos']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
        }
        break;
        
    case 'read':
        $stmt = $genero->read();
        $generos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($generos);
        break;
        
    case 'readOne':
        $genero->idGenero = isset($_GET['id']) ? $_GET['id'] : die();
        if($genero->readOne()) {
            $genero_arr = array(
                "idGenero" => $genero->idGenero,
                "nombre" => $genero->nombre,
                "descripcion" => $genero->descripcion
            );
            echo json_encode($genero_arr);
        }
        break;
        
    case 'update':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $genero->idGenero = $_POST['idGenero'];
            $genero->nombre = $_POST['nombre'];
            $genero->descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : null;
            
            if($genero->update()) {
                echo json_encode(['success' => true, 'message' => 'Género actualizado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar género']);
            }
        }
        break;
        
    case 'delete':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $genero->idGenero = $_POST['id'];
            
            if($genero->delete()) {
                echo json_encode(['success' => true, 'message' => 'Género eliminado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar género']);
            }
        }
        break;
        
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Acción no válida',
            'action_recibida' => $action,
            'get_params' => $_GET,
            'post_params' => array_keys($_POST),
            'request' => $_REQUEST
        ]);
        break;
}
} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error del servidor: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}
?>
