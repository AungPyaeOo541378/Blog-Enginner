<?php

 $sever="localhost";
 $portNum="8888";
 $dbName="BlogTest";
 $userName ="root";
 $userPassword ="root";

 try{
   $pdo= new PDO ("mysql:host=$sever;port=$portNum;dbname=$dbName",$userName,$userPassword);
 }catch(PDOException $error){ 
       echo "Data Base connection is Fail".$error;
 }

?>