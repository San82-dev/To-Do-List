<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
require __DIR__ . '/includes/funciones.php';
$resultado = obtener_tareas();
?>
<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <link rel="stylesheet" href="build/styles.css">
</head>
<body>

<header>
    <h1>Control de Tareas</h1>
</header>

<nav>
    <a href="AggTarea.php">Añadir Tarea</a>
</nav>

<div class="container">
<table>
<tr>
    <th style="color: #2563eb;">ID</th> 
    <th>Título</th>
    <th>Descripción</th>
    <th>Prioridad</th>
    <th>Estado</th>
    <th>Recurrencia</th>
    <th>Etiquetas</th>
    <th>Fecha Límite</th>
    <th>Fecha Creación</th>
    <th>Acciones</th>
</tr>

<?php while($fila = mysqli_fetch_assoc($resultado)): ?>
<tr>
    <td style="color: white;"><?php echo $fila['id']; ?></td>
    <td><?php echo $fila['titulo']; ?></td>
    <td><?php echo $fila['descripcion']; ?></td>
    <td><?php echo $fila['prioridad']; ?></td>
    <td><?php echo $fila['estado']; ?></td>
    <td><?php echo $fila['recurrencia']; ?></td>
    <td><?php echo $fila['etiquetas']; ?></td>
    <td><?php echo $fila['fecha_limite']; ?></td>
    <td><?php echo $fila['fecha_creacion']; ?></td>
    <td>
        <a href="EditTarea.php?id=<?php echo $fila['id']; ?>">Editar</a> |
        <a href="EliTarea.php?id=<?php echo $fila['id']; ?>">Eliminar</a>
    </td>
</tr>

<?php endwhile; ?>

</table>
</div>
</body>
</html>

