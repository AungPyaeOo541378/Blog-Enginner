<?php
 require_once("./layout/header.php");
 require_once("./layout/navbar.php");
 require_once("../dataBase/dbConnection.php");

 $id = $_GET['id'];
 $sql = "select * from category where id=?";
 $res = $pdo->prepare($sql);
 $res->execute([$id]);
 $Data = $res->fetch(PDO::FETCH_ASSOC);


 
?>

<div class="row">
    <div class="col offset-3 mt-5">
        <form action="update.php?id=<?php echo $Data['id']?>" method="post">
            <div class="col-4 ms-5 p-3 bg-info rounded-3 offset-3">
                <input type="text" name="newCategoryName"  class="form-control" value="<?php echo $Data['name']?>">
                <br>
                <input type="submit" value="Update" class="btn btn-primary">
            </div>
        </form>
    </div>
</div>




<?php require_once("./layout/footer.php");?>