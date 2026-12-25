<?php 
session_start();
require __DIR__ ."/DAL/devicesDAL.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = trim($_POST["name"] ?? "");
$serial_number= trim($_POST["serial_number"] ??"");
$status = trim($_POST["status"] ?? "");
$location_id = ($_POST["location_id"] ?? 0);

$erreurs = [];
if(empty($name)) {
        $erreurs[] = "Le nom est obligatoire";
    }
if(empty($serial_number)) {
    $erreurs[] = "Le numéro de série et obligatoire
     ";
}
if(empty($erreurs)) {
    $result = addDevice($name, $serial_number , $status , $location_id);
    if($result) {
        header("Location: index.php");
        exit();
    }else{
    $erreurs[] = "Erreur lors de l'ajout de l'equipement ";
    }
}
$_SESSION["erreurs"] = $erreurs;
header("Location: create.php");
exit();
}else {
    header("Location: index.php");
    exit();
}
?>
