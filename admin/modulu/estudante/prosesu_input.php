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

    mysqli_query($koneksaun, "INSERT INTO estudante (nre, naran, sexu,
     id_dep, tinan_tama, hela_fatin, nu_telefone, data_moris)
     VALUES('$nre', '$naran', '$sexu', '$dep', '$tinantama', '$helafatin', 
     '$nutelef', '$datamoris')");

    header("Location: ../../media.php?modulu=view_estudante");
    exit;
    
}
?>