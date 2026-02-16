<?php
include("conexion.php");

if(isset($_POST['id_cliente']) && isset($_POST['id_producto'])) {
    $idCliente = $_POST['id_cliente'];
    $idProducto = $_POST['id_producto'];
    $fecha = date("Y-m-d");

    $conexion->query("INSERT INTO pedidos (id_cliente,id_producto,fecha) VALUES ($idCliente,$idProducto,'$fecha')");
}
?>

<h2>Crear Pedido</h2>
<form method="post">
    Cliente:
    <select name="id_cliente">
        <?php
        $res = $conexion->query("SELECT * FROM clientes WHERE borrado=0");
        while($fila = $res->fetch_assoc()){
            echo "<option value='".$fila['id_cliente']."'>".$fila['nombre']."</option>";
        }
        ?>
    </select><br>
    Producto:
    <select name="id_producto">
        <?php
        $res = $conexion->query("SELECT * FROM productos WHERE borrado=0");
        while($fila = $res->fetch_assoc()){
            echo "<option value='".$fila['id_producto']."'>".$fila['nombre']."</option>";
        }
        ?>
    </select><br>
    <input type="submit" value="Crear Pedido">
</form>

<h3>Pedidos Existentes</h3>
<?php
$sql = "SELECT pedidos.id_pedido, clientes.nombre AS cliente, productos.nombre AS producto, pedidos.fecha
        FROM pedidos
        JOIN clientes ON pedidos.id_cliente=clientes.id_cliente
        JOIN productos ON pedidos.id_producto=productos.id_producto";
$resultado = $conexion->query($sql);
while($fila = $resultado->fetch_assoc()) {
    echo $fila['id_pedido']." - ".$fila['cliente']." - ".$fila['producto']." - ".$fila['fecha']."<br>";
}
?>
