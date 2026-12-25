<?php 
require __DIR__ ."/DAL/devicesDAL.php";
if (isset($_POST["id"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $serial_number = $_POST["serial_number"];
    $status = $_POST["status"];
    $location_id = $_POST["location_id"];
    $result = updateDevices($id, $name, $serial_number, $status, $location_id);
 if ($result) {
    header("Location: index.php");
    exit();
}
}
header("Location: index.php");
exit(); 
?>