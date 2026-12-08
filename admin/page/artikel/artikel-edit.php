<?php
    require_once('../model/Artikel.php');
    $id = $_GET['id'];
    $artikel = new Artikel();
    $row = $artikel->getById($id);

    if($_SERVER['REQUEST_METHOD']=='POST'){
    
        $tanggal = $_POST['tanggal'];
        $penulis = $_POST['penulis'];
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $posting = $_POST['posting'];        

        $result = $artikel->update($id, $tanggal, $penulis, $judul, $deskripsi, $posting);
        if($result){
            $pesan = 'edited';
        }else{
            $pesan = 'gagal';
        }
        header('location: ../admin/dashboard.php?modul=artikel&page=artikel-daftar&pesan='.$pesan);
        exit;
    }
?>
<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h2 class="mt-4 mb-4"><i class="fas fa-edit"></i> Edit Artikel</h2>
            <form action="<?=$_SERVER['REQUEST_URI']; ?>" method="post">
                <div class="form-group">
                    <div class="col-md-3">
                        <label for="tanggal">Tanggal Artikel</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control"
                            value="<?=$row['tanggal'];?>">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6">
                        <label for="penulis">Nama Penulis</label>
                        <input type="text" name="penulis" class="form-control"
                            placeholder="masukan nama penulis artikel" value="<?=$row['penulis'];?>">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="judul">Judul Artikel</label>
                        <input type="text" name="judul" class="form-control" placeholder="masukan judul artikel"
                            value="<?=$row['judul'];?>">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="deskripsi">Deskripsi Artikel</label>
                        <textarea name="deskripsi" class="form-control" row="3"><?=$row['deskripsi']?></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="posting">Posting</label>
                        <input type="radio" name="posting" value="Tidak" <?=($row['posting']=='tidak')?'checked':'';?>>
                        Tidak
                        <input type="radio" name="posting" value="ya" <?=($row['posting']=='ya')?'checked':'';?>>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-lg-12">
                        <button type="submit" name="simpan" class="btn btn-sm btn-info"><i class="fa fa-save"></i>
                            Simpan</button>
                        <button type="reset" name="batal" class="btn btn-sm btn-warning"><i class="fa fa-undo"></i>
                            Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--END container-fluid-->