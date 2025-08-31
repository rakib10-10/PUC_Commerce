<?php
$dsn ="mysql:host=localhost;dbname=online_shopping";
$dbusername="root";
$dbpassword="";
try{
    $pdo=new PDO($dsn,$dbusername,$dbpassword);
    $pdo-setAttribute(PDO::ATTR_ERRMODE,PDO,PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    echo "Connection failed : ".$e->getMessage();
}