<?php
require __DIR__ . '/includes/funciones.php';

require __DIR__ . '/includes/database.php';
$id = $_GET['id'];

$sql = "SELECT * FROM tareas WHERE id='$id'";
$resultado = mysqli_query($db, $sql);
$tarea = mysqli_fetch_assoc($resultado);

if($_POST){
    editar_tarea($_POST);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Editar Tarea</title>
<link rel="stylesheet" href="build/styles.css">
</head>
<body>

<nav><a>To-Do List</a></nav>

<div class="container">
<form method="POST" id="formTarea">
<input type="hidden" name="id" value="<?php echo $tarea['id']; ?>">

<input name="titulo" value="<?php echo $tarea['titulo']; ?>" required>
<textarea name="descripcion"><?php echo $tarea['descripcion']; ?></textarea>
<input name="prioridad" value="<?php echo $tarea['prioridad']; ?>" required>
<input name="estado" value="<?php echo $tarea['estado']; ?>" required>
<input name="recurrencia" value="<?php echo $tarea['recurrencia']; ?>">
<input name="etiquetas" value="<?php echo $tarea['etiquetas']; ?>">
<input type="date" name="fecha_limite" value="<?php echo $tarea['fecha_limite']; ?>" required>

<button>Actualizar</button>
<button type="button" onclick="window.location.href='index.php'">Cancelar</button>
</form>
<script src="js/validiations.js"></script>
</div>

</body>
</html>