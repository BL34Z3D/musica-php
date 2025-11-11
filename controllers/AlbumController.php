<?php
require_once '../config/database.php';
require_once '../models/Album.php';

$database = new Database();
$db = $database->getConnection();
$album = new Album($db);

$action = $_REQUEST['action'] ?? '';

switch($action) {
    case 'create':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $album->titulo = $_POST['titulo'];
            $album->selloDiscografico = $_POST['selloDiscografico'];
            $album->fechaLanzamiento = $_POST['fechaLanzamiento'];
            $album->idGeneroPrincipal = !empty($_POST['idGeneroPrincipal']) ? $_POST['idGeneroPrincipal'] : null;
            
            if($album->create()) {
                echo json_encode(['success' => true, 'message' => 'Álbum creado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear álbum']);
            }
        }
        break;
        
    case 'read':
        $stmt = $album->read();
        $albumes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($albumes);
        break;
        
    case 'readOne':
        $album->idAlbum = isset($_GET['id']) ? $_GET['id'] : die();
        if($album->readOne()) {
            $album_arr = array(
                "idAlbum" => $album->idAlbum,
                "titulo" => $album->titulo,
                "selloDiscografico" => $album->selloDiscografico,
                "fechaLanzamiento" => $album->fechaLanzamiento,
                "idGeneroPrincipal" => $album->idGeneroPrincipal
            );
            echo json_encode($album_arr);
        }
        break;
        
    case 'update':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $album->idAlbum = $_POST['idAlbum'];
            $album->titulo = $_POST['titulo'];
            $album->selloDiscografico = $_POST['selloDiscografico'];
            $album->fechaLanzamiento = $_POST['fechaLanzamiento'];
            $album->idGeneroPrincipal = !empty($_POST['idGeneroPrincipal']) ? $_POST['idGeneroPrincipal'] : null;
            
            if($album->update()) {
                echo json_encode(['success' => true, 'message' => 'Álbum actualizado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar álbum']);
            }
        }
        break;
        
    case 'delete':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $album->idAlbum = $_POST['id'];
            
            if($album->delete()) {
                echo json_encode(['success' => true, 'message' => 'Álbum eliminado exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar álbum']);
            }
        }
        break;
        
    default:
        echo json_encode(['message' => 'Acción no válida']);
        break;
}
?>
