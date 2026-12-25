<?php 
require __DIR__ ."/DAL/devicesDAL.php";
if (isset($_GET["id"])) {
$id = $_GET["id"];

deleteDevices($id);
}
header("Location: index.php");
exit();
?>