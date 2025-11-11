<?php
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../models/Genero.php';
require_once '../models/Interprete.php';
require_once '../models/Album.php';
require_once '../models/Cancion.php';

$database = new Database();
$db = $database->getConnection();

$genero = new Genero($db);
$interprete = new Interprete($db);
$album = new Album($db);
$cancion = new Cancion($db);

$stats = [
    'generos' => $genero->read()->rowCount(),
    'interpretes' => $interprete->read()->rowCount(),
    'albumes' => $album->read()->rowCount(),
    'canciones' => $cancion->read()->rowCount()
];

echo json_encode($stats);
?>
