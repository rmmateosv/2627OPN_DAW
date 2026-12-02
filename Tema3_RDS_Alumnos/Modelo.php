<?php
class Modelo
{
    private $conexion;

    function __construct()
    {
        //Establecer conexión con BD en AWS
        //Ponemos las credenciales en el código
        //NO SE DEBE HACER!!!!
        $host = 'servidor2daw.clnfa5ei1okv.us-east-1.rds.amazonaws.com';
        $us = 'usAlumnos';
        $ps = 'Usuario1.';
        $url='mysql:host=' . $host . ':port=3306;dbname=alumnos';
        try {
            $this->conexion = new PDO($url, $us, $ps);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
    public function getConexion(){
        return $this->conexion;
    }
}
