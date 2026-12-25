<?php
function getDevices($search = ""): array
{
 $config = require __DIR__."/dbConfig.php";
 $conn = mysqli_connect($config["servername"],$config["username"],$config["password"],$config["dbname"]);
  if(!$conn) {
  return [];
 }
 $query = "SELECT devices.id, devices.name, devices.serial_number,
     devices.status, locations.name AS location_name
     FROM devices
     INNER JOIN locations ON devices.location_id = locations.id
     WHERE devices.name LIKE ? ";

$stmt = mysqli_prepare($conn, $query);
$search = "%".$search."%" ;
    mysqli_stmt_bind_param($stmt, "s", $search);
    mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
    $devices = mysqli_fetch_all($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    
    return $devices;
}

function addDevice($name, $serial_number, $status, $location_id)
{
    $config = require __DIR__."/dbConfig.php";
    $conn = mysqli_connect($config["servername"],$config["username"], $config["password"], $config["dbname"]);
if(!$conn){
return false;
}
$query = "INSERT INTO devices (name, serial_number, status , location_id)
          VALUES(?,?,?,?)";

 $stmt = mysqli_prepare($conn, $query);
 mysqli_stmt_bind_param($stmt, "sssi", $name, $serial_number, $status, $location_id);
 $result = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $result;
 
}

function getLocations():array
{
    $config = require __DIR__."/dbConfig.php"; 
    $conn = mysqli_connect($config["servername"],$config["username"], $config["password"], $config["dbname"]);
if(!$conn){
    return [];
    }
    $query = "SELECT id, name FROM locations";
    $result = mysqli_query($conn, $query);
    $locations = mysqli_fetch_all($result);
    mysqli_close($conn);
    return $locations;
}

function deleteDevices($id)
{
 $config = require __DIR__."/dbConfig.php";
    $conn = mysqli_connect($config["servername"],$config["username"], $config["password"], $config["dbname"]);
if(!$conn){
return false;
}
$query = "DELETE FROM devices WHERE id =?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt,"i", $id);
$result = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);
return $result;
}

function getDevicesById($id):array
{
    $config = require __DIR__."/dbConfig.php";
    $conn = mysqli_connect($config["servername"],$config["username"], $config["password"],$config["dbname"]);
    if(!$conn){
        return [];  
    }
$query = "SELECT * FROM devices WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt,"i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
if(!$result){
    exit();
}
$device = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);
return $device ?? [] ;   
}
function updateDevices($id,$name,$serial_number,$status,$location_id)
{
 
    $config = require __DIR__."/dbConfig.php";
    $conn = mysqli_connect($config["servername"],$config["username"], $config["password"],$config["dbname"]);
    if(!$conn){
        return false;  
    }   
    $query = "UPDATE devices 
    SET name =?, serial_number =? , status=?,location_id = ?
    WHERE id =? ";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt,"sssii", $name ,$serial_number,$status,$location_id , $id);
    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $result ;
}