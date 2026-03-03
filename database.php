<?php
$db = mysqli_connect('localhost', 'root', '', 'tareas');
if(!$db){
    echo "Error de conexión";
    exit;
}
?>