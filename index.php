<?php

require_once 'modelo/alumno.php';
//variable (va en minuscula)
$alumno = new Alumno();


$alumno->Nombre = 'Juan';
$alumno->Apellido = 'Perez';
$alumno->Curso = '1ro';
$alumno->Division = '2do';

$alumno->MostrarAlumno();

?>