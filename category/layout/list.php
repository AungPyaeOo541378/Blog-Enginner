<?php
  require_once("./header.php");
  require_once("../../dataBaseConnect/dbConnection.php");

  $categoryRequireStatus= false;
 

  //category insert data
    $categoryListSql= "select * from category order by created_at desc";
    $response=$pdo->prepare($categoryListSql);
    $response->execute();
    $categoryData=$response->fetchAll(PDO::FETCH_ASSOC);

  //category creat
  if(isset($_POST['btn_creat'])){

    if($_POST['categoryName']!=""){ 
    $categoryName=$_POST['categoryName'];
    $sql = "insert into category  (name) values (?)";
            $res = $pdo->prepare($sql);
            $res->execute([$categoryName]);

    $categoryRequireStatus= false;

    header("Location:list.php");
 }else{
    $categoryRequireStatus= true;
 };
  };
  
?>


<div class="container">
    <div class="row m-3">
        <div class="col-4 p-5 rounded-2 me-2">
            <form action="" method="post">
                <div class="">
                    <input type="text" name="categoryName" id="" class="form-control" placeholder="Creat category name..." >
                   <?php
                     if($categoryRequireStatus){
                        echo '<small class="text-danger">Need to fill Category Name !!!</small>';
                     };
                   ?>
                </div><br>
                <div>
                    <input type="submit" value="Creat" class="btn btn-primary" name="btn_creat">
                </div>
            </form>
        </div>
        <div class="col bg-info p-5 rounded-2">
                    <?php
                foreach($categoryData as $item){

                  $categoryName= $item['name'];
                  $id= $item['id'];
                    echo "
                    <div class='rounded-2 shadow-sm mb-3 p-3 bg-white'>
                       <div class='row'>
                          <div class='col-10'>$categoryName</div>
                       
                          <div class='col'>
                           <a href='./updatePage.php?id=$id' class='btn btn-success'> <i class='fa-solid fa-pen-to-square'></i></a>
                           <a href='./delete.php?id=$id' class='btn btn-danger'> <i class='fa-solid fa-trash'></i></a>
                           
                        </div>
                        </div>

                    </div>";

                    
                    }
               
            
            ?>

        </div>
    </div>
</div>


<?php
    require_once("./footer.php");
?>

