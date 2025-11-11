<?php
require_once '../config/database.php';
require_once '../models/Calificacion.php';

$database = new Database();
$db = $database->getConnection();
$calificacion = new Calificacion($db);

$action = $_REQUEST['action'] ?? '';

switch($action) {
    case 'create':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $calificacion->idUsuario = $_POST['idUsuario'];
            $calificacion->idCancion = $_POST['idCancion'];
            $calificacion->calificacion = $_POST['calificacion'];
            $calificacion->comentario = $_POST['comentario'];
            $calificacion->fechaCalificacion = $_POST['fechaCalificacion'];
            $calificacion->horaCalificacion = $_POST['horaCalificacion'];
            
            if($calificacion->create()) {
                echo json_encode(['success' => true, 'message' => 'Calificación creada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear calificación']);
            }
        }
        break;
        
    case 'read':
        $stmt = $calificacion->read();
        $calificaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($calificaciones);
        break;
        
    case 'readOne':
        $calificacion->idCalificacion = isset($_GET['id']) ? $_GET['id'] : die();
        if($calificacion->readOne()) {
            $calificacion_arr = array(
                "idCalificacion" => $calificacion->idCalificacion,
                "idUsuario" => $calificacion->idUsuario,
                "idCancion" => $calificacion->idCancion,
                "calificacion" => $calificacion->calificacion,
                "comentario" => $calificacion->comentario,
                "fechaCalificacion" => $calificacion->fechaCalificacion,
                "horaCalificacion" => $calificacion->horaCalificacion
            );
            echo json_encode($calificacion_arr);
        }
        break;
        
    case 'update':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $calificacion->idCalificacion = $_POST['idCalificacion'];
            $calificacion->idUsuario = $_POST['idUsuario'];
            $calificacion->idCancion = $_POST['idCancion'];
            $calificacion->calificacion = $_POST['calificacion'];
            $calificacion->comentario = $_POST['comentario'];
            $calificacion->fechaCalificacion = $_POST['fechaCalificacion'];
            $calificacion->horaCalificacion = $_POST['horaCalificacion'];
            
            if($calificacion->update()) {
                echo json_encode(['success' => true, 'message' => 'Calificación actualizada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar calificación']);
            }
        }
        break;
        
    case 'delete':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $calificacion->idCalificacion = $_POST['id'];
            
            if($calificacion->delete()) {
                echo json_encode(['success' => true, 'message' => 'Calificación eliminada exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar calificación']);
            }
        }
        break;
        
    default:
        echo json_encode(['message' => 'Acción no válida']);
        break;
}
?>
