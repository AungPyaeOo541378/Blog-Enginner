<?php
  require_once("./layout/header.php");
  require_once("./layout/navbar.php");
  require_once("../dataBase/dbConnection.php");

  $categoryStatus=false;

   $categorySql= "select * from category order by id desc";
   $responce= $pdo->prepare($categorySql);
   $responce->execute();
   $Data= $responce->fetchAll(PDO::FETCH_ASSOC);

  
   
 //category add

  if(isset($_POST['categoryName'])){
       $categoryName = $_POST['categoryName'];

    if($categoryName!=""){

    $categoryName = $_POST['categoryName'];
    
    $sql ="insert into category set name=? ";
    $res = $pdo->prepare($sql);
    $res->execute([$categoryName]);
    
    $categoryStatus=false;

    header("Location: list.php");
    }else{
        $categoryStatus=true;
    }

  }


?>

<div class="container">
    <div class="row">
        <div class="col-5">
            <form action="" method="post">
                    <div class="col-6 m-3 p-3">
                        <input type="text" name="categoryName"  class="form-control border-info rounded-3" placeholder="Create Category Name ......">
                        <?php
                            if($categoryStatus){
                                echo "<small class='text-danger te'>Category Name is required</small>";
                            }?>
                        <br>
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                
            </form>
        </div>
        <div class="col-7">
             <?php
                     foreach($Data as $item){
                        $showCategory = $item['name'];
                        $id = $item['id'];
                        echo "
                         <div class='row m-3 p-3 rounded-3 bg-info'>
                           <div class='col-10'> 
                             $showCategory
                           </div>
                           <div class='col'>
                             <a href='updatePage.php?id=$id' class='btn btn-primary'><i class='fa-solid fa-pen-to-square'></i></a>
                             <a href='delete.php?id=$id' class='btn btn-primary'><i class='fa-solid fa-trash'></i></i></a>
                           </div>
                         </div>
                        ";

                       }

            ?>
        </div>
    </div>
</div>

<?php
  require_once("./layout/footer.php");
?>