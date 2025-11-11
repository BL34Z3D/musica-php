<?php
require_once '../config/database.php';
require_once '../models/Reproduccion.php';

$database = new Database();
$db = $database->getConnection();
$reproduccion = new Reproduccion($db);

$action = $_REQUEST['action'] ?? '';

switch($action) {
    case 'create':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reproduccion->idUsuario = $_POST['idUsuario'];
            $reproduccion->idCancion = $_POST['idCancion'];
            $reproduccion->fechaReproduccion = $_POST['fechaReproduccion'];
            $reproduccion->horaReproduccion = $_POST['horaReproduccion'];
            $reproduccion->segundosReproducidos = $_POST['segundosReproducidos'];
            
            if($reproduccion->create()) {
                echo json_encode(['success' => true, 'message' => 'Reproducción creada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear reproducción']);
            }
        }
        break;
        
    case 'read':
        $stmt = $reproduccion->read();
        $reproducciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($reproducciones);
        break;
        
    case 'readOne':
        $reproduccion->idReproduccion = isset($_GET['id']) ? $_GET['id'] : die();
        if($reproduccion->readOne()) {
            $reproduccion_arr = array(
                "idReproduccion" => $reproduccion->idReproduccion,
                "idUsuario" => $reproduccion->idUsuario,
                "idCancion" => $reproduccion->idCancion,
                "fechaReproduccion" => $reproduccion->fechaReproduccion,
                "horaReproduccion" => $reproduccion->horaReproduccion,
                "segundosReproducidos" => $reproduccion->segundosReproducidos
            );
            echo json_encode($reproduccion_arr);
        }
        break;
        
    case 'update':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reproduccion->idReproduccion = $_POST['idReproduccion'];
            $reproduccion->idUsuario = $_POST['idUsuario'];
            $reproduccion->idCancion = $_POST['idCancion'];
            $reproduccion->fechaReproduccion = $_POST['fechaReproduccion'];
            $reproduccion->horaReproduccion = $_POST['horaReproduccion'];
            $reproduccion->segundosReproducidos = $_POST['segundosReproducidos'];
            
            if($reproduccion->update()) {
                echo json_encode(['success' => true, 'message' => 'Reproducción actualizada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar reproducción']);
            }
        }
        break;
        
    case 'delete':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reproduccion->idReproduccion = $_POST['id'];
            
            if($reproduccion->delete()) {
                echo json_encode(['success' => true, 'message' => 'Reproducción eliminada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar reproducción']);
            }
        }
        break;
        
    default:
        echo json_encode(['message' => 'Acción no válida']);
        break;
}
?>
