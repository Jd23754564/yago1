<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de Conexión</h1>";

echo "<p>PHP está funcionando correctamente.</p>";

// Test de conexión
$servidor = "localhost";
$usuario = "root";
$password = "";
$bbdd = "gestion_pedidos";

echo "<h2>Intentando conectar...</h2>";
echo "<p>Servidor: $servidor</p>";
echo "<p>Usuario: $usuario</p>";
echo "<p>Base de datos: $bbdd</p>";

$conexion = mysqli_connect($servidor, $usuario, $password, $bbdd);

if (!$conexion) {
    echo "<p style='color:red;'>ERROR: " . mysqli_connect_error() . "</p>";
    echo "<h3>Posible solución:</h3>";
    echo "<ol>";
    echo "<li>Verifica que MySQL esté iniciado en XAMPP</li>";
    echo "<li>Abre phpMyAdmin: <a href='http://localhost/phpmyadmin'>http://localhost/phpmyadmin</a></li>";
    echo "<li>Ejecuta el archivo sql/database.sql</li>";
    echo "</ol>";
} else {
    echo "<p style='color:green;'>✓ Conexión exitosa!</p>";
    
    // Verificar si existen las tablas
    $sql = "SHOW TABLES";
    $resultado = mysqli_query($conexion, $sql);
    
    if ($resultado) {
        echo "<h3>Tablas encontradas:</h3>";
        echo "<ul>";
        while ($fila = mysqli_fetch_array($resultado)) {
            echo "<li>" . $fila[0] . "</li>";
        }
        echo "</ul>";
    }
    
    mysqli_close($conexion);
}
?>
