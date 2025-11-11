<?php
// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // No mostrar errores en la salida
ini_set('log_errors', 1); // Registrar errores en el log del servidor

header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    require_once '../models/Cancion.php';

    $database = new Database();
    $db = $database->getConnection();

    if(!$db) {
        throw new Exception("Error de conexión a la base de datos.");
    }

    $cancion = new Cancion($db);

    $action = $_REQUEST['action'] ?? '';

    switch($action) {
        case 'create':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $cancion->titulo = $_POST['titulo'];
                $cancion->duracion = $_POST['duracion'];
                $cancion->tempoBPM = !empty($_POST['tempoBPM']) ? $_POST['tempoBPM'] : null;
                $cancion->idioma = !empty($_POST['idioma']) ? $_POST['idioma'] : null;
                $cancion->esInstrumental = isset($_POST['esInstrumental']) ? 1 : 0;
                $cancion->fechaLanzamiento = !empty($_POST['fechaLanzamiento']) ? $_POST['fechaLanzamiento'] : null;
                $cancion->idAlbumOriginal = !empty($_POST['idAlbumOriginal']) ? $_POST['idAlbumOriginal'] : null;
                $cancion->idGenero = !empty($_POST['idGenero']) ? $_POST['idGenero'] : null;
                $cancion->idInterpretePrincipal = !empty($_POST['idInterpretePrincipal']) ? $_POST['idInterpretePrincipal'] : null;
                
                if($cancion->create()) {
                    echo json_encode(['success' => true, 'message' => 'Canción creada exitosamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al crear la canción en la base de datos.']);
                }
            }
            break;
            
        case 'read':
            $stmt = $cancion->read();
            $canciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($canciones);
            break;

        case 'readOne':
            $cancion->idCancion = isset($_GET['id']) ? $_GET['id'] : die();
            if($cancion->readOne()) {
                $cancion_arr = array(
                    "idCancion" => $cancion->idCancion,
                    "titulo" => $cancion->titulo,
                    "duracion" => $cancion->duracion,
                    "tempoBPM" => $cancion->tempoBPM,
                    "idioma" => $cancion->idioma,
                    "esInstrumental" => $cancion->esInstrumental,
                    "fechaLanzamiento" => $cancion->fechaLanzamiento,
                    "idAlbumOriginal" => $cancion->idAlbumOriginal,
                    "idGenero" => $cancion->idGenero,
                    "idInterpretePrincipal" => $cancion->idInterpretePrincipal
                );
                echo json_encode($cancion_arr);
            }
            break;
            
        case 'update':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                if(!isset($_POST['idCancion']) || empty($_POST['idCancion'])) {
                    echo json_encode(['success' => false, 'message' => 'ID de canción no proporcionado']);
                    exit;
                }
                
                $cancion->idCancion = $_POST['idCancion'];
                $cancion->titulo = $_POST['titulo'];
                $cancion->duracion = $_POST['duracion'];
                $cancion->tempoBPM = !empty($_POST['tempoBPM']) ? $_POST['tempoBPM'] : null;
                $cancion->idioma = !empty($_POST['idioma']) ? $_POST['idioma'] : null;
                $cancion->esInstrumental = isset($_POST['esInstrumental']) && $_POST['esInstrumental'] == '1' ? 1 : 0;
                $cancion->fechaLanzamiento = !empty($_POST['fechaLanzamiento']) ? $_POST['fechaLanzamiento'] : null;
                $cancion->idAlbumOriginal = !empty($_POST['idAlbumOriginal']) ? $_POST['idAlbumOriginal'] : null;
                $cancion->idGenero = !empty($_POST['idGenero']) ? $_POST['idGenero'] : null;
                $cancion->idInterpretePrincipal = !empty($_POST['idInterpretePrincipal']) ? $_POST['idInterpretePrincipal'] : null;
                
                if($cancion->update()) {
                    echo json_encode(['success' => true, 'message' => 'Canción actualizada exitosamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al actualizar la canción en la base de datos']);
                }
            }
            break;

        case 'delete':
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                if(!isset($_POST['id']) || empty($_POST['id'])) {
                    echo json_encode(['success' => false, 'message' => 'ID de canción no proporcionado']);
                    exit;
                }
                
                $cancion->idCancion = $_POST['id'];
                
                if($cancion->delete()) {
                    echo json_encode(['success' => true, 'message' => 'Canción eliminada exitosamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al eliminar canción']);
                }
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} catch (Throwable $e) {
    error_log("Error en CancionController: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());
    echo json_encode(['success' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
}
?>
