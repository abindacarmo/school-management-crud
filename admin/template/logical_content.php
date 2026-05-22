 <div class="right_col" role="main">

 <?php

 if(!isset($_GET['modulu'])){
    include "template/baranda.php";
 }
 elseif($_GET['modulu'] == 'view_estudante'){ // hanesan mos modulu=view_estudante
    include "modulu/estudante/view_estudante.php";
 }
 elseif($_GET['modulu'] == 'form_estudante'){
   include "modulu/estudante/form_estudante.php";
 }
elseif($_GET['modulu'] == 'edit_estudante'){
   include "modulu/estudante/edit.php";
}

?>

</div>