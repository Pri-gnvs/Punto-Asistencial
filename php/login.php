<?php 
include_once("conexion.php");
$verificar = $conn->prepare('SELECT DNI, Clave, Rol from escuela where DNI = :Dni');
	$verificar->bindParam(":Dni", $_POST['Dni'], PDO::PARAM_STR);
	$verificar->execute();
	$fila = $verificar->fetch(PDO::FETCH_ASSOC);

	 if ($fila) {
			if (password_verify($_POST['Password'], $fila['Clave'])) {
	           $rol = $fila['Rol'];
	            switch ($rol) {
	            	case 1:
	            		header("Location: Director.html");
	            		break;
	            	case 2:
	            		header("Location: Preceptor.html");
	            		break;
	            	case 3:
	            		header("Location: Estudiantes.html");
	            		break;
	            	default:
	            		header("Location: error.php");
	            		break;
	            }
	        } else {
	            header("Location: error.php");
	        }
	}	
?>