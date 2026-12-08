<?php
    require_once('../model/Artikel.php');
    $id = $_GET['id'];
    $artikel = new Artikel();
    $row = $artikel->getById($id);
?>
<div class="container-fluid">
    <h2 class="mt-4 mb-4"><i class="fa fa-eye"></i> Detail Artikel</h2>

    <table class="table table-borderless table-hover">
        <tbody>
            <tr>
                <td width="20%"><i class="fa fa-calendar"></i> Tanggal Artikel</td>
                <td><?=$row['tanggal'];?></td>
            </tr>
            <tr>
                <td width="20%"><i class="fa fa-user"></i> Penulis</td>
                <td><?=$row['penulis'];?></td>
            </tr>

            <tr>
                <td width="20%"><i class="fa fa-edit"></i> Deskripsi Artikel</td>
                <td><?=$row['deskripsi'];?></td>
            </tr>

            <tr>
                <td width="20%"><i class="fa fa-check"></i> Posting</td>
                <td><?=$row['posting'];?></td>
            </tr>

        </tbody>
    </table>

</div><!--END container-fluid-->
