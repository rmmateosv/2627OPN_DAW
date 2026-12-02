<?php
require_once 'Modelo.php';

//Crear un modelo para trabajar con la BD
$modelo = new Modelo();
if($modelo->getConexion()==null){
    $mensajes[] = 'No hay conexión';
}
else{
    //Lógica
}
?>