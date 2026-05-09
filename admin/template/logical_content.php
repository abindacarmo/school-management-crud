 <div class="right_col" role="main">

 <?php

 if(!isset($_GET['modulu'])){
    include "template/baranda.php";
 }
 elseif($_GET['modulu'] == 'view_estudante'){ // hanesan mos modulu=view_estudante
    include "modulu/estudante/view_estudante.php";
 }


?>

</div>