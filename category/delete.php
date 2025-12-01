<?php

require_once("../dataBase/dbConnection.php");
  
  $id = $_GET['id'];

  $sql ="delete from category where id=?";
  $res=$pdo->prepare($sql);
  $res->execute([$id]);

  header("Location: list.php");

?>