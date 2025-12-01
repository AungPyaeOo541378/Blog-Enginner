<?php
  require_once("./header.php");
  require_once("../../dataBaseConnect/dbConnection.php");
  require_once("../../source/navbar.php");
?>

<div class="container">
   <div class="row">
    <div class="col-4 p-5 rounded-2 me-2">
      <form action="" method="post">
         <div>
          <img src="" id="output">
         </div>
         <div>
          <input type="file" name="" id="" class="form-control" onchange="loadFile(event)">
         </div>
      </form>
    </div>
    <div class="col">

    </div>
   </div>
</div>







<?php
  require_once("./footer.php");
?>