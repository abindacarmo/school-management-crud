<div class="card">
    <div class="card-header">
        <h3 class="card-title">Lista Dados Estudante</h3><br><br>
        <a href="?modulu=form_estudante"><span class = "btn btn-info btn-sm">Aumenta</span></a><br>
    </div>

    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NRE</th>
                    <th>Naran</th>
                    <th>Sexo</th>
                    <th>Departamento</th>
                    <th>Tinan Tama</th>
                    <th>Hela fatin</th>
                    <th>Nu. Telefone</th>
                    <th>Data Moris</th>
                    <th>Asaun</th>
                </tr>
            </thead>
            <tbody>

                <?php
                    $query = mysqli_query($koneksaun, "SELECT estudante.*, departamento.naran_dep  FROM estudante, departamento WHERE estudante.id_dep=departamento.id_dep");
                    $no = 1;
                    while($dados = mysqli_fetch_array($query)){;?>
                            <tr>
                                <td> <?php echo $no++; ?> </td> <!-- $no++ = $no = $no + 1 -->
                                <td> <?php echo $dados['nre'];?> </td> 
                                <td> <?=  $dados['naran'] ?> </td>
                                <td><?=  $dados['sexu'] ?></td>
                                <td><?=  $dados['naran_dep'] ?></td>
                                <td><?=  $dados['tinan_tama'] ?></td>
                                <td><?=  $dados['hela_fatin'] ?></td>
                                <td><?=  $dados['nu_telefone'] ?></td>
                                <td><?=  $dados['data_moris'] ?></td>
                                <td>
                                    <button class="btn btn-warning"><a href="?modulu=edit_estudante&hadia=<?= $dados['nre'] ?>">Hadia</a></button>
                                    <button class="btn btn-danger"><a href="#">Hamoos</a></button>
                                </td>
                            </tr>

                <?php }; ?>
            </tbody>
        </table>
    </div>
</div>