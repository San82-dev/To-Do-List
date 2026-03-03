<?php
require __DIR__ . '/includes/funciones.php';

if($_POST){
    insertar_tarea($_POST);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Agregar Tarea</title>
<link rel="stylesheet" href="build/styles.css">
</head>
<body>

<nav><a>To-Do List</a></nav>

<div class="container">
<form method="POST" id="formTarea">

<input name="titulo" placeholder="Título de la tarea" required>
<textarea name="descripcion" placeholder="Descripción"></textarea>
<input name="prioridad" placeholder="Prioridad de la tarea (Alta, Media, Baja)" required>
<input name="estado" placeholder="Estado de la tarea" required>
<input name="recurrencia" placeholder="Recurrencia (Diaria, Semanal, Mensual)">
<input name="etiquetas" placeholder="Etiquetas separadas por comas">
<input type="date" name="fecha_limite" required>

<button type="button" onclick="window.location.href='index.php'">Cancelar</button>
<button type="reset">Limpiar</button>
<button>Guardar Tarea</button>

</form>
</div>
<script src="js/validiations.js"></script>


</body>
</html>