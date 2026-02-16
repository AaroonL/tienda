<?php
include("conexion.php");

// Borrar lógico
if(isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    $conexion->query("UPDATE clientes SET borrado=1 WHERE id_cliente=$id");
}

// Cargar datos para editar
if(isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $res = $conexion->query("SELECT * FROM clientes WHERE id_cliente=$id");
    $cliente = $res->fetch_assoc();
}

// Insertar o actualizar
if(isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    if(isset($_POST['id_cliente'])) {
        $id = $_POST['id_cliente'];
        $conexion->query("UPDATE clientes SET nombre='$nombre', email='$email', telefono='$telefono' WHERE id_cliente=$id");
    } else {
        $conexion->query("INSERT INTO clientes (nombre,email,telefono) VALUES ('$nombre','$email','$telefono')");
    }
}

// Buscar
if(isset($_POST['buscar'])) {
    $nombre_buscar = $_POST['buscar'];
    $sql = "SELECT * FROM clientes WHERE nombre LIKE '%$nombre_buscar%' AND borrado=0";
} else {
    $sql = "SELECT * FROM clientes WHERE borrado=0";
}
$resultado = $conexion->query($sql);
?>

<h2>Formulario Cliente</h2>
<form method="post">
    <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente'] ?? ''; ?>">
    Nombre: <input type="text" name="nombre" value="<?php echo $cliente['nombre'] ?? ''; ?>"><br>
    Email: <input type="text" name="email" value="<?php echo $cliente['email'] ?? ''; ?>"><br>
    Teléfono: <input type="text" name="telefono" value="<?php echo $cliente['telefono'] ?? ''; ?>"><br>
    <input type="submit" value="Guardar">
</form>

<h3>Buscar Cliente</h3>
<form method="post">
    <input type="text" name="buscar">
    <input type="submit" value="Buscar">
</form>

<h3>Lista de Clientes</h3>
<?php
while($fila = $resultado->fetch_assoc()) {
    echo $fila['id_cliente'].' - '.$fila['nombre'].' - '.$fila['email'].' - '.$fila['telefono'].' ';
    echo "<a href='clientes.php?editar=".$fila['id_cliente']."'>Editar</a> ";
    echo "<a href='clientes.php?borrar=".$fila['id_cliente']."'>Borrar</a><br>";
}
?>
