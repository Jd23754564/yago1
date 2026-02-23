<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - Sistema de Gestión</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistema de Gestión de Pedidos</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="pages/clientes.php">Clientes</a></li>
                    <li><a href="pages/productos.php">Productos</a></li>
                    <li><a href="pages/pedidos.php">Pedidos</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <div class="card">
            <h2>Bienvenido al Sistema de Gestión de Pedidos</h2>
            <p>Esta aplicación permite gestionar clientes, productos y pedidos de forma sencilla.</p>
        </div>

        <div class="home-grid">
            <div class="home-card">
                <h3>Clientes</h3>
                <p>Gestiona la información de tus clientes</p>
                <a href="pages/clientes.php" class="btn btn-primary">Gestionar Clientes</a>
            </div>
            
            <div class="home-card">
                <h3>Productos</h3>
                <p>Administra tu catálogo de productos</p>
                <a href="pages/productos.php" class="btn btn-primary">Gestionar Productos</a>
            </div>
            
            <div class="home-card">
                <h3>Pedidos</h3>
                <p>Registra y consulta pedidos</p>
                <a href="pages/pedidos.php" class="btn btn-primary">Gestionar Pedidos</a>
            </div>
        </div>
    </main>
    
    <footer>
        <div class="container">
            <p>&copy; 2026 Sistema de Gestión de Pedidos</p>
        </div>
    </footer>
</body>
</html>
