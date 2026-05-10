<?php
include "../../conn/conn.php";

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
        <form action = "modulu/estudante/prosesu_input.php" method="POST">
            <div class="card-body">
                <div class="form-group">
                    <label for="nre">NRE</label>
                    <input type="text" name="nre" class="form-control" id="nre" placeholder="prense nre">
                </div>
                <div class="form-group">
                    <label for="naran">Naran Kompletu</label>
                    <input type="text" name="naran" class="form-control" id="naran">
                </div>

                <div class="form-group">
                    <label for="sexo">Sexo</label>
                    <select name="sexo" id="sexo" class="form-control select2">
                        <option value="mane">Hili Sexu</option>
                        <option value="mane">Mane</option>
                        <option value="feto">Feto</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="departamento">Departamento</label>
                    <select name="depart" id="departamento">
                        <option value="">Hili departamento</option>

                        <?php
                        while($lina = mysqli_fetch_array($depart)){;?>
                        <option value="<?=  $lina['id_dep'] ?>"><?= $lina['naran_dep'] ?></option>

                        <?php } ?>

                        ?>
                        
                    </select>
                </div>

                <div class="form-group">
                    <label for="tnn_tama">Tinan Tama</label>
                    <input type="text" name="tnn_tama" class="form-control" id="tnn_tama">
                </div>

                <div class="form-group">
                    <label for="hela_fatin">Hela-Fatin</label>
                    <input type="text" name="hela_fatin" class="form-control" id="hela_fatin">
                </div>

                <div class="form-group">
                    <label for="nu_telef">No. Telefone</label>
                    <input type="text" name="nu_telef" class="form-control" id="nu_telef">
                </div>

                <div class="form-group">
                    <label for="data_moris">Data Moris</label>
                    <input type="text" name="data_moris" class="form-control" id="data_moris">
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" name="rai_dadus" class="btn btn-warning">Rai dados</button>
            </div>
        </form>
    </div>
</div>

