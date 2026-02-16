<?php
include("conexion.php");

// Borrar lógico
if(isset($_GET['borrar'])){
    $id = $_GET['borrar'];
    $conexion->query("UPDATE productos SET borrado=1 WHERE id_producto=$id");
}

// Cargar datos para editar
if(isset($_GET['editar'])){
    $id = $_GET['editar'];
    $res = $conexion->query("SELECT * FROM productos WHERE id_producto=$id");
    $producto = $res->fetch_assoc();
}

// Insertar o actualizar producto
if(isset($_POST['nombre'])){
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    if(isset($_POST['id_producto']) && $_POST['id_producto'] != ''){
        $id = $_POST['id_producto'];
        $conexion->query("UPDATE productos SET nombre='$nombre', precio=$precio, stock=$stock WHERE id_producto=$id");
    } else {
        $conexion->query("INSERT INTO productos (nombre, precio, stock) VALUES ('$nombre',$precio,$stock)");
    }
}

// Buscar productos
if(isset($_POST['buscar'])){
    $nombre_buscar = $_POST['buscar'];
    $sql = "SELECT * FROM productos WHERE nombre LIKE '%$nombre_buscar%' AND borrado=0";
} else {
    $sql = "SELECT * FROM productos WHERE borrado=0";
}
$resultado = $conexion->query($sql);
?>

<h2>Formulario Producto</h2>
<form method="post">
    <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto'] ?? ''; ?>">
    Nombre: <input type="text" name="nombre" value="<?php echo $producto['nombre'] ?? ''; ?>"><br>
    Precio: <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio'] ?? ''; ?>"><br>
    Stock: <input type="number" name="stock" value="<?php echo $producto['stock'] ?? 0; ?>"><br>
    <input type="submit" value="Guardar">
</form>

<h3>Buscar Producto</h3>
<form method="post">
    <input type="text" name="buscar">
    <input type="submit" value="Buscar">
</form>

<h3>Lista de Productos</h3>
<?php
while($fila = $resultado->fetch_assoc()){
    echo $fila['id_producto'] . " - " . $fila['nombre'] . " - " . $fila['precio'] . " € - Stock: " . $fila['stock'] . " ";
    echo "<a href='productos.php?editar=".$fila['id_producto']."'>Editar</a> ";
    echo "<a href='productos.php?borrar=".$fila['id_producto']."'>Borrar</a><br>";
}
?>
