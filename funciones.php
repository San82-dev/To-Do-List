<?php

function obtener_tareas() {
    require 'database.php';
    $sql = "SELECT * FROM tareas ORDER BY fecha_creacion DESC";
    return mysqli_query($db, $sql);
}

function insertar_tarea($datos) {
    require 'database.php';

    $sql = "INSERT INTO tareas(titulo, descripcion, prioridad, estado, recurrencia, etiquetas, fecha_limite)
            VALUES(
            '$datos[titulo]',
            '$datos[descripcion]',
            '$datos[prioridad]',
            '$datos[estado]',
            '$datos[recurrencia]',
            '$datos[etiquetas]',
            '$datos[fecha_limite]'
            )";

    mysqli_query($db, $sql);
}

function editar_tarea($datos) {
    require 'database.php';

    $sql = "UPDATE tareas SET
            titulo='$datos[titulo]',
            descripcion='$datos[descripcion]',
            prioridad='$datos[prioridad]',
            estado='$datos[estado]',
            recurrencia='$datos[recurrencia]',
            etiquetas='$datos[etiquetas]',
            fecha_limite='$datos[fecha_limite]'
            WHERE id='$datos[id]'";

    mysqli_query($db, $sql);
}

function eliminar_tarea($datos) {
    require 'database.php';

    $sql = "DELETE FROM tareas WHERE id='$datos[id]'";
    mysqli_query($db, $sql);
}
?>