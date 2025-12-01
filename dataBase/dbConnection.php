<?php
   
   $server = "localhost";
   $portNumber ="8888";
   $dbName = "BlogTest";
   $userName ="root";
   $userPassword ="root";
 

 try{
    $pdo = new PDO ("mysql:host=$server;port=$portNumber;dbname=$dbName",$userName,$userPassword);
    // echo " db connection ok";
 }catch(PDOException $error){
    echo "db connection fail".$error;
 }
?>
