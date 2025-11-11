<?php
// Test de registro de usuario
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de Registro de Usuario</h1>";

// Simular datos POST
$_POST['action'] = 'register';
$_POST['email'] = 'test' . time() . '@test.com'; // Email único
$_POST['password'] = 'test123';
$_POST['nombres'] = 'Usuario';
$_POST['apellidos'] = 'Prueba';
$_POST['sexo'] = 'Otro';
$_POST['fechaNacimiento'] = '1990-01-01';
$_POST['paisNacimiento'] = 'México';
$_POST['paisResidencia'] = 'México';
$_POST['idioma'] = 'Español';

echo "<h2>Datos enviados:</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h2>Resultado del registro:</h2>";

// Incluir el controlador
session_start();
ob_start();
include 'controllers/AuthController.php';
$output = ob_get_clean();

echo "<pre>";
echo htmlspecialchars($output);
echo "</pre>";

// Decodificar JSON
$result = json_decode($output, true);
if($result) {
    echo "<h3>JSON decodificado:</h3>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    
    if($result['success']) {
        echo "<p style='color: green; font-weight: bold;'>✓ Registro exitoso!</p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>✗ Error: " . $result['message'] . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Error al decodificar JSON</p>";
}
?>
