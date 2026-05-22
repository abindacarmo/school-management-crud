<?php
include "../../conn/conn.php";

if(isset($_POST['rai_dadus'])){
    $nre = $_POST['nre'];
    $naran = $_POST['naran'];
    $sexu = $_POST['sexo'];
    $dep = $_POST['depart'];
    $tinantama = $_POST['tnn_tama'];
    $helafatin = $_POST['hela_fatin'];
    $nutelef = $_POST['nu_telef'];
    $datamoris = $_POST['data_moris'];

    mysqli_query($koneksaun, "UPDATE estudante SET naran='$naran', sexu='$sexu', id_dep='$dep',
     tinan_tama='$tinantama', hela_fatin='$helafatin', nu_telefone='$nutelef',
     data_moris='$datamoris' WHERE nre='$nre'");

    header("Location: ../../media.php?modulu=view_estudante");
    exit;
    
}
?>