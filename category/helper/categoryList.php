<?php
    $categorySql= "select * from category order by id desc";
    $responce= $pdo->prepare($categorySql);
    $responce->execute();
    $Data= $responce->fetchAll(PDO::FETCH_ASSOC);
?>