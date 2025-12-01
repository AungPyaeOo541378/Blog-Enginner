<?php
    require_once("../dataBase/dbConnection.php");

    $id = $_GET['id'];
   
    $newCategoryName = $_POST['newCategoryName'];

    $sql = "update category set name = ? where id = ?";
    $res = $pdo->prepare($sql);
    $res->execute([$newCategoryName, $id]);

    header("location: list.php");
?>