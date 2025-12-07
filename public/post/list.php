<?php
require_once("./layout/header.php");
require_once("./layout/navbar.php");
require_once("../../dataBase/dbConnection.php");


   $categorySql= "select * from category";
    $responce= $pdo->prepare($categorySql);
    $responce->execute();
    $Data= $responce->fetchAll(PDO::FETCH_ASSOC);




?>

<div class="container">
    <div class="row">
        <div class="col-4">
            <form action="">
               <div class="">
                 <div>
                   <img src="" id="output" class=" w-100">
                 </div>
                 <div class="mt-2">
                   <input type="file" name="" class="form-control" onchange="loadFile(event)">
               </div>
               </div>

               <div class="mt-2">
                <input type="text" name="" class="form-control" placeholder="Enter Title ....">
               </div>
               <div>
                <textarea name="" id="" cols="30" rows="10" class="form-control mt-2" placeholder="Enter Description ...."></textarea>
               </div>
               <div>
                <select name="" class="form-select mt-2">
                   <option value="">Select Category.....</option>
                    <?php
                         foreach($Data as $item){
                            $categoryName = $item['name'];
                            echo "<option value=''>".$categoryName."</option>";
                         }
                    ?>
                
                </select>
               </div>
            </form>
        </div>
        <div class="col-8"> </div>
    </div>
</div>


<?php
require_once("./layout/footer.php");
?>