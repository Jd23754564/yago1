<?php
// 1. Configuración de errores y conexión
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
require_once "../config/conexion.php";

// 2. Inicialización de variables para evitar Warnings
$mensaje = "";
$tipo_mensaje = "";
$producto_editar = null;
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';

// 3. Lógica de Crear Producto
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $sql = "INSERT INTO productos (nombre, precio, borrado) VALUES ('$nombre', $precio, 0)";
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Producto creado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al crear producto: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// 4. Lógica de Modificar Producto
if (isset($_POST['modificar'])) {
    $id = $_POST['id_producto'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $sql = "UPDATE productos SET nombre='$nombre', precio=$precio WHERE id_producto=$id";
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Producto modificado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al modificar producto";
        $tipo_mensaje = "error";
    }
}

// 5. Lógica de Borrado Lógico
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    $sql = "UPDATE productos SET borrado=1 WHERE id_producto=$id";
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Producto eliminado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al eliminar producto";
        $tipo_mensaje = "error";
    }
}

// 6. Lógica de Edición (Cargar datos)
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $sql_editar = "SELECT * FROM productos WHERE id_producto=$id";
    $res_editar = mysqli_query($conexion, $sql_editar);
    $producto_editar = mysqli_fetch_assoc($res_editar);
}

// 7. Consulta para la lista de productos
$sql = "SELECT * FROM productos WHERE borrado=0";
if ($busqueda != '') {
    $sql .= " AND nombre LIKE '%$busqueda%'";
}
$sql .= " ORDER BY nombre";
$resultado = mysqli_query($conexion, $sql);

$titulo = "Gestión de Productos";
include '../includes/header.php';
?>

<h2>Gestión de Productos</h2>

<?php if ($mensaje != ''): ?>
    <div class="mensaje mensaje-<?php echo $tipo_mensaje; ?>">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Buscar Producto</h3>
    <form method="GET" action="productos.php" class="form-inline">
        <input type="text" name="buscar" placeholder="Nombre del producto..." value="<?php echo $busqueda; ?>">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="productos.php" class="btn btn-secondary">Ver Todos</a>
    </form>
</div>

<div class="card">
    <h3><?php echo $producto_editar ? 'Editar Producto' : 'Crear Nuevo Producto'; ?></h3>
    <form method="POST" action="productos.php">
        <?php if ($producto_editar): ?>
            <input type="hidden" name="id_producto" value="<?php echo $producto_editar['id_producto']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nombre del Producto:</label>
            <input type="text" name="nombre" required value="<?php echo $producto_editar ? $producto_editar['nombre'] : ''; ?>">
        </div>
        <div class="form-group">
            <label>Precio (€):</label>
            <input type="number" step="0.01" name="precio" required value="<?php echo $producto_editar ? $producto_editar['precio'] : ''; ?>">
        </div>
        
        <?php if ($producto_editar): ?>
            <button type="submit" name="modificar" class="btn btn-success">Guardar Cambios</button>
            <a href="productos.php" class="btn btn-secondary">Cancelar</a>
        <?php else: ?>
            <button type="submit" name="crear" class="btn btn-success">Crear Producto</button>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Lista de Productos</h3>
    <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($prod = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?php echo $prod['id_producto']; ?></td>
                        <td><?php echo $prod['nombre']; ?></td>
                        <td><?php echo number_format($prod['precio'], 2); ?> €</td>
                        <td>
                            <a href="?editar=<?php echo $prod['id_producto']; ?>" class="btn btn-warning">Editar</a>
                            <a href="?borrar=<?php echo $prod['id_producto']; ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No se encontraron productos.</p>
    <?php endif; ?>
</div>

<?php
mysqli_close($conexion);
include '../includes/footer.php';
?>
