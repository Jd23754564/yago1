<?php
// 1. Configuración de errores y conexión
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
require_once "../config/conexion.php";

// 2. Inicialización de variables
$mensaje = "";
$tipo_mensaje = "";

// 3. Lógica de Crear Pedido
if (isset($_POST['crear'])) {
    $id_cliente = $_POST['id_cliente'];
    $id_producto = $_POST['id_producto'];
    $fecha = $_POST['fecha'];
    
    $sql = "INSERT INTO pedidos (id_cliente, id_producto, fecha) VALUES ($id_cliente, $id_producto, '$fecha')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "Pedido creado correctamente";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al crear pedido: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// 4. Consultas para los desplegables (Selects)
$sql_clientes = "SELECT id_cliente, nombre FROM clientes WHERE borrado=0 ORDER BY nombre";
$resultado_clientes = mysqli_query($conexion, $sql_clientes);

$sql_productos = "SELECT id_producto, nombre, precio FROM productos WHERE borrado=0 ORDER BY nombre";
$resultado_productos = mysqli_query($conexion, $sql_productos);

// 5. Consulta para la lista de pedidos (con INNER JOIN para ver nombres en vez de IDs)
$sql_pedidos = "SELECT p.id_pedido, p.fecha, c.nombre AS cliente, pr.nombre AS producto, pr.precio 
                FROM pedidos p 
                INNER JOIN clientes c ON p.id_cliente = c.id_cliente 
                INNER JOIN productos pr ON p.id_producto = pr.id_producto 
                ORDER BY p.fecha DESC";
$resultado_pedidos = mysqli_query($conexion, $sql_pedidos);

$titulo = "Gestión de Pedidos";
include '../includes/header.php';
?>

<h2>Gestión de Pedidos</h2>

<?php if ($mensaje != ''): ?>
    <div class="mensaje mensaje-<?php echo $tipo_mensaje; ?>">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Crear Nuevo Pedido</h3>
    <form method="POST" action="pedidos.php">
        <div class="form-group">
            <label>Cliente:</label>
            <select name="id_cliente" required>
                <option value="">Seleccione un cliente...</option>
                <?php while($c = mysqli_fetch_assoc($resultado_clientes)): ?>
                    <option value="<?php echo $c['id_cliente']; ?>"><?php echo $c['nombre']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Producto:</label>
            <select name="id_producto" required>
                <option value="">Seleccione un producto...</option>
                <?php while($p = mysqli_fetch_assoc($resultado_productos)): ?>
                    <option value="<?php echo $p['id_producto']; ?>"><?php echo $p['nombre']; ?> (<?php echo $p['precio']; ?>€)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Fecha:</label>
            <input type="date" name="fecha" required value="<?php echo date('Y-m-d'); ?>">
        </div>

        <button type="submit" name="crear" class="btn btn-success">Crear Pedido</button>
    </form>
</div>

<div class="card">
    <h3>Lista de Pedidos Realizados</h3>
    <?php if ($resultado_pedidos && mysqli_num_rows($resultado_pedidos) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($ped = mysqli_fetch_assoc($resultado_pedidos)): ?>
                    <tr>
                        <td><?php echo $ped['id_pedido']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($ped['fecha'])); ?></td>
                        <td><?php echo $ped['cliente']; ?></td>
                        <td><?php echo $ped['producto']; ?></td>
                        <td><?php echo number_format($ped['precio'], 2); ?> €</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay pedidos registrados aún.</p>
    <?php endif; ?>
</div>

<?php
mysqli_close($conexion);
include '../includes/footer.php';
?>
