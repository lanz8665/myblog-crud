<div class="container-fluid">
    <h2 class="mt-4 mb-4"><i class="fa fa-newspaper"></i> Artikel</h2>

    <div class="mb-2">
        <a href="<?='dashboard.php?modul=artikel&page=artikel-tambah';?>" class="btn btn-primary btn-sm"
            title="tambah artikel baru" data-toggle="tooltip" data-placement="top"><i class="fa fa-plus-circle"></i>
            Tambah Artikel</a>
    </div>
    <?php
        if (isset($_GET['pesan'])) {
            switch ($_GET['pesan']) {
                case 'sukses':
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Sukses!</strong> Artikel baru berhasil ditambahkan.
                        </div>';
                    break;

                case 'edited':
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Sukses!</strong> Artikel berhasil dirubah.
                        </div>';
                    break;
                case 'deleted':
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Sukses!</strong> Artikel berhasil dihapus.
                        </div>';
                    break;
            }
        }    
    ?>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th class="text-center" width="5%">NO</th>
                <th width="15%">TANGGAL</th>
                <th>PENULIS</th>
                <th>JUDUL</th>
                <th>DESKRIPSI</th>
                <th>POSTING</th>
                <th width="10%">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php
                require_once('../model/Artikel.php');
                $artikel = new Artikel();
                $artikels = $artikel->getAll();
                $no=1;
                foreach($artikels as $row):
            ?>
            <tr>
                <td class="text-center"><?=$no++;?></td>
                <td><?=$row['tanggal'];?></td>
                <td><?=$row['penulis'];?></td>
                <td><?=$row['judul'];?></td>
                <td><?=$row['deskripsi'];?></td>
                <td class="text-center">
                    <?php
                    if($row['posting']==='tidak'){
                        echo '<span class="text-warning">'.ucwords($row['posting']).'</span>';
                    }else{
                        echo '<span class="text-info">'.ucwords($row['posting']).'</span>';

                    }
                    ?>
                </td>
                <td class="text-center">
                    <a href="<?='dashboard.php?modul=artikel&page=artikel-detail&id='.$row['id'];?>" title="detail"
                        data-toggle="tooltip" data-placement="top"><i class="fa fa-eye text-success"></i></a>
                    <a href="<?='dashboard.php?modul=artikel&page=artikel-edit&id='.$row['id'];?>" title="edit"
                        data-toggle="tooltip" data-placement="top"><i class="fa fa-edit text-warning"></i></a>
                    <a href="<?='dashboard.php?modul=artikel&page=artikel-hapus&id='.$row['id'];?>" title="hapus"
                        data-toggle="tooltip" data-placement="top"><i class="fa fa-trash text-danger"
                            onclick="return confirm('data ini akan dihapus, apakah anda yakin? ');"></i></a>
                </td>

            </tr>
            <?php
                endforeach;
            ?>
        </tbody>
    </table>

</div>
<!--END container-fluid-->