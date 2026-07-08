<?php
$dns="mysql:host=localhost;dbname=project";
$user="root";
$pass="";
$option= array(
    PDO::MYSQL_ATTR_INIT_COMMAND =>"SET NAMES UTF8"
);

try{
    $connect=new PDO($dns,$user,$pass);
    $connect->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "failed". $e->getMessage();
}



?>