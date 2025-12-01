<?php

require_once("../../dataBaseConnect/dbConnection.php");

 $id= $_GET["id"];
 $updateCategory=$_POST["updateCategoryName"];

$sql="update category set name=? where id=?";
$res=$pdo->prepare($sql);
$res->execute([$updateCategory,$id]);

header("Location:list.php");

