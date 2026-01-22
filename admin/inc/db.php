<?php 
$host = "localhost";
$user = "root";
$password = "";
$db = "mastara_cafe";

try {
    $con = new PDO("mysql:host=$host;dbname=$db", $user, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connection Succesful";
} catch (PDOException $e) {
    echo "Connection Error" . $e->getMessage();
    
}
?>