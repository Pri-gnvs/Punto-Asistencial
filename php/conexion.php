<?php
$SERVERNAME="localhost";
$username="root";
$password="";
$dbname="punto asistencial";
try{
   $conn = new PDO("mysql:host=$SERVERNAME; dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "error", $e -> getMessage(); 
}
?>