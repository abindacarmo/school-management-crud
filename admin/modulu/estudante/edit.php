<?php
include "../../conn/conn.php";

$nre = $_GET['hadia'];

$query = mysqli_query($koneksaun, "SELECT estudante.*, departamento.naran_dep  FROM estudante, departamento WHERE estudante.id_dep=departamento.id_dep AND nre=$nre");

$dados = mysqli_fetch_array($query);

$depart = mysqli_query($koneksaun, "SELECT * FROM departamento");
?>



<div class="col-md-9">
    <!-- general form elements -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Aumenta Dados Estudante</h3>
        </div>
        <!-- /.card-header -->
         
        <!-- form start -->
        <form action = "modulu/estudante/prosesu_edit.php" method="POST">
            <div class="card-body">
                <div class="form-group">
                    <label for="nre">NRE</label>
                    <input type="text" name="nre" class="form-control" id="nre" value="<?= $dados['nre'] ?>">
                </div>
                <div class="form-group">
                    <label for="naran">Naran Kompletu</label>
                    <input type="text" name="naran" class="form-control" id="naran" value="<?= $dados['naran'] ?>">
                </div>

                <div class="form-group">
                    <label for="sexo">Sexo</label>
                    <input type="text" name="sexo" class="form-control" id="sexo" value="<?= $dados['sexu'] ?>">
                </div>

                <div class="form-group">
                    <label for="departamento">Departamento</label>

                        <?php
                            echo " <select name='depart' id='departamento' class='form-control'>";
                                while($dep = mysqli_fetch_array($depart)){

                                    if($dep['id_dep'] == $dados['id_dep']){
                                        $selected = 'selected';
                                    }
                                    else{
                                        $selected = '';
                                    }

                                    echo "<option value='$dep[id_dep]' $selected >$dep[naran_dep]</option>";
                                }
                                
                                echo "</select>";
                        ?>

                </div>

                <div class="form-group">
                    <label for="tnn_tama">Tinan Tama</label>
                    <input type="text" name="tnn_tama" class="form-control" id="tnn_tama" value="<?= $dados['tinan_tama'] ?>">
                </div>

                <div class="form-group">
                    <label for="hela_fatin">Hela-Fatin</label>
                    <input type="text" name="hela_fatin" class="form-control" id="hela_fatin" value="<?= $dados['hela_fatin'] ?>">
                </div>

                <div class="form-group">
                    <label for="nu_telef">No. Telefone</label>
                    <input type="text" name="nu_telef" class="form-control" id="nu_telef" value="<?= $dados['nu_telefone'] ?>">
                </div>

                <div class="form-group">
                    <label for="data_moris">Data Moris</label>
                    <input type="text" name="data_moris" class="form-control" id="data_moris" value="<?= $dados['data_moris'] ?>">
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" name="rai_dadus" class="btn btn-warning">Rai dados</button>
            </div>
        </form>
    </div>
</div>