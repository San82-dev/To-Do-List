<?php
require __DIR__ . '/includes/funciones.php';

require __DIR__ . '/includes/database.php';
$id = $_GET['id'];

$sql = "SELECT * FROM tareas WHERE id='$id'";
$resultado = mysqli_query($db, $sql);
$tarea = mysqli_fetch_assoc($resultado);

if($_POST){
    eliminar_tarea($_POST);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Eliminar Tarea</title>
<link rel="stylesheet" href="build/styles.css">
</head>
<body>

<nav><a>To-Do List</a></nav>

<div class="container">
<form method="POST">
<input type="hidden" name="id" value="<?php echo $tarea['id']; ?>">

<p>¿Seguro que deseas eliminar la tarea? <strong><?php echo $tarea['titulo']; ?></strong>?</p>

<button>Eliminar</button>
<button type="button" onclick="window.location.href='index.php'">Cancelar</button>
</form>
</div>

</body>
</html>