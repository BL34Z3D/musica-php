<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

echo "<h2>Estructura de Generos:</h2>";
$stmt = $conn->query('DESCRIBE Generos');
echo "<pre>";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "</pre>";

echo "<h2>Estructura de Interpretes:</h2>";
$stmt = $conn->query('DESCRIBE Interpretes');
echo "<pre>";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "</pre>";

echo "<h2>Estructura de Albumes:</h2>";
$stmt = $conn->query('DESCRIBE Albumes');
echo "<pre>";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "</pre>";
?>
