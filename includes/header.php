<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($titulo) ? $titulo : 'Sistema de Gestión'; ?></title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistema de Gestión de Pedidos</h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="../pages/clientes.php">Clientes</a></li>
                    <li><a href="../pages/productos.php">Productos</a></li>
                    <li><a href="../pages/pedidos.php">Pedidos</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
