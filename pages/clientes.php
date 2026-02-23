<?php
// 1. Configuración de errores y conexión
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
require_once "../config/conexion.php";

// 2. Inicialización de variables para evitar Warnings
$mensaje = "";
$tipo_mensaje = "";
$cliente_editar = null;
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';

// 3. Lógica de Crear Cliente
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $sql = "INSERT INTO clientes (nombre, email, telefono, borrado) VALUES ('$nombre', '$email', '$telefono', 0)";
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Cliente creado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al crear cliente: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// 4. Lógica de Modificar Cliente
if (isset($_POST['modificar'])) {
    $id = $_POST['id_cliente'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $sql = "UPDATE clientes SET nombre='$nombre', email='$email', telefono='$telefono' WHERE id_cliente=$id";
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Cliente modificado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al modificar cliente";
        $tipo_mensaje = "error";
    }
}

// 5. Lógica de Borrado Lógico
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    $sql = "UPDATE clientes SET borrado=1 WHERE id_cliente=$id";
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Cliente eliminado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al eliminar cliente";
        $tipo_mensaje = "error";
    }
}

// 6. Lógica de Edición (Cargar datos en el formulario)
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $sql_editar = "SELECT * FROM clientes WHERE id_cliente=$id";
    $res_editar = mysqli_query($conexion, $sql_editar);
    $cliente_editar = mysqli_fetch_assoc($res_editar);
}

// 7. Consulta para la lista de clientes
$sql = "SELECT * FROM clientes WHERE borrado=0";
if ($busqueda != '') {
    $sql .= " AND nombre LIKE '%$busqueda%'";
}
$sql .= " ORDER BY nombre";
$resultado = mysqli_query($conexion, $sql);

$titulo = "Gestión de Clientes";
include '../includes/header.php';
?>

<h2>Gestión de Clientes</h2>

<?php if ($mensaje != ''): ?>
    <div class="mensaje mensaje-<?php echo $tipo_mensaje; ?>">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Buscar Cliente</h3>
    <form method="GET" action="clientes.php" class="form-inline">
        <input type="text" name="buscar" placeholder="Nombre del cliente..." value="<?php echo $busqueda; ?>">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="clientes.php" class="btn btn-secondary">Ver Todos</a>
    </form>
</div>

<div class="card">
    <h3><?php echo $cliente_editar ? 'Editar Cliente' : 'Crear Nuevo Cliente'; ?></h3>
    <form method="POST" action="clientes.php">
        <?php if ($cliente_editar): ?>
            <input type="hidden" name="id_cliente" value="<?php echo $cliente_editar['id_cliente']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required value="<?php echo $cliente_editar ? $cliente_editar['nombre'] : ''; ?>">
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required value="<?php echo $cliente_editar ? $cliente_editar['email'] : ''; ?>">
        </div>
        <div class="form-group">
            <label>Teléfono:</label>
            <input type="tel" name="telefono" value="<?php echo $cliente_editar ? $cliente_editar['telefono'] : ''; ?>">
        </div>
        
        <?php if ($cliente_editar): ?>
            <button type="submit" name="modificar" class="btn btn-success">Guardar Cambios</button>
            <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
        <?php else: ?>
            <button type="submit" name="crear" class="btn btn-success">Crear Cliente</button>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Lista de Clientes</h3>
    <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cliente = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?php echo $cliente['id_cliente']; ?></td>
                        <td><?php echo $cliente['nombre']; ?></td>
                        <td><?php echo $cliente['email']; ?></td>
                        <td><?php echo $cliente['telefono']; ?></td>
                        <td>
                            <a href="?editar=<?php echo $cliente['id_cliente']; ?>" class="btn btn-warning">Editar</a>
                            <a href="?borrar=<?php echo $cliente['id_cliente']; ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No se encontraron clientes.</p>
    <?php endif; ?>
</div>

<?php
mysqli_close($conexion);
include '../includes/footer.php';
?>
