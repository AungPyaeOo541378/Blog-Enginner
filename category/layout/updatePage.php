<?php

require_once("./header.php");
require_once("../../dataBaseConnect/dbConnection.php")
?>

<?php
 $id=$_GET['id'];
 $sql="select * from category where id=?";
 $res=$pdo->prepare($sql);
 $res->execute([$id]);

 $data=$res->fetch(PDO::FETCH_ASSOC);


?>

<div  class="container mt-5">
    <div class="mt-3 p-3">
     <a href="list.php" > Category Page<i class="fa-regular fa-hand-point-left"></i></a>
    </div>
    
    <div class="col-6 mt-3 offect-3 rounded-2 bg-info">
         <form action="update.php?id=<?php echo $id; ?>" class="m-3 p-5" method="post">
            
            <input type="text" class="form-control" name="updateCategoryName" value="<?php echo $data['name'];?>"><br>
            <input type="submit" class="btn btn-success" value="Update">
            
         </form>
    
    </div>
</div>


 <?php
  require_once("./footer.php");
?>