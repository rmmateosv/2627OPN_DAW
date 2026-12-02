<?php
require_once 'controlador.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="nombre" id="" placeholder="Nombre">
        <input type="text" name="curso" id="" placeholder="Curso">
        <button type="submit" name="crear">Crear Alumno</button>
    </form>
    <?php 
        if(isset($mensajes)){
            foreach($mensajes as $m){
                echo '<p>'.$m.'</p>';
            }
        }
     ?>
    
</body>
</html>