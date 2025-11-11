<?php
// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // No mostrar errores en la salida
ini_set('log_errors', 1); // Registrar errores en el log del servidor

header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    require_once '../models/Interprete.php';

    $database = new Database();
    $db = $database->getConnection();

    if(!$db) {
        throw new Exception("Error de conexión a la base de datos.");
    }

    $interprete = new Interprete($db);

    $action = $_REQUEST['action'] ?? '';

    switch($action) {
        case 'create':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $interprete->nombre = $_POST['nombre'];
                $interprete->añoLanzamiento = !empty($_POST['añoLanzamiento']) ? $_POST['añoLanzamiento'] : null;
                $interprete->añoRetiro = !empty($_POST['añoRetiro']) ? $_POST['añoRetiro'] : null;
                $interprete->tipoInterprete = $_POST['tipoInterprete'];
                $interprete->idGeneroPrincipal = !empty($_POST['idGeneroPrincipal']) ? $_POST['idGeneroPrincipal'] : null;
                
                if($interprete->create()) {
                    echo json_encode(['success' => true, 'message' => 'Intérprete creado exitosamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al crear intérprete']);
                }
            }
            break;
            
        case 'read':
            $stmt = $interprete->read();
            $interpretes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($interpretes);
            break;
            
        case 'readOne':
            $interprete->idInterprete = isset($_GET['id']) ? $_GET['id'] : die();
            if($interprete->readOne()) {
                $interprete_arr = array(
                    "idInterprete" => $interprete->idInterprete,
                    "nombre" => $interprete->nombre,
                    "añoLanzamiento" => $interprete->añoLanzamiento,
                    "añoRetiro" => $interprete->añoRetiro,
                    "tipoInterprete" => $interprete->tipoInterprete,
                    "idGeneroPrincipal" => $interprete->idGeneroPrincipal
                );
                echo json_encode($interprete_arr);
            }
            break;
            
        case 'update':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $interprete->idInterprete = $_POST['idInterprete'];
                $interprete->nombre = $_POST['nombre'];
                $interprete->añoLanzamiento = !empty($_POST['añoLanzamiento']) ? $_POST['añoLanzamiento'] : null;
                $interprete->añoRetiro = !empty($_POST['añoRetiro']) ? $_POST['añoRetiro'] : null;
                $interprete->tipoInterprete = $_POST['tipoInterprete'];
                $interprete->idGeneroPrincipal = !empty($_POST['idGeneroPrincipal']) ? $_POST['idGeneroPrincipal'] : null;
                
                if($interprete->update()) {
                    echo json_encode(['success' => true, 'message' => 'Intérprete actualizado exitosamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al actualizar intérprete']);
                }
            }
            break;
            
        case 'delete':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $interprete->idInterprete = $_POST['idInterprete'];
                
                if($interprete->delete()) {
                    echo json_encode(['success' => true, 'message' => 'Intérprete eliminado exitosamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al eliminar intérprete']);
                }
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
}
?>
