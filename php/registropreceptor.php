<?php
include_once ("conexion.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = ($_POST['nombre']);
    $DNI = ($_POST['Dni']);
    $contrasena = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    if (!empty($nombre) && !empty($DNI) && !empty($contrasena)) {
        $stmt = $conn->prepare("INSERT INTO escuela (Nombre_Completo, DNI, Clave, Rol) VALUES (:nombre, :Dni, :Clave, 3)");
       $stmt-> bindParam(":Dni", $_POST['Dni']);
       $stmt-> bindParam(":Clave", $contrasena);
       $stmt-> bindParam(":nombre", $_POST['nombre']);
        if ($stmt->execute()) {
            echo "Registro exitoso.";
            header("Location: registropreceptor.html");
        } else {
            echo "Error al registrar: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Por favor complete todos los campos.";
    }
}
?>