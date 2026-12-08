<?php
    require_once('../model/Artikel.php');
    $artikel = new Artikel();

    if($_SERVER['REQUEST_METHOD']=='POST'){

        $tanggal = $_POST['tanggal'];
        $penulis = $_POST['penulis'];
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $posting = $_POST['posting'];
        

        $result = $artikel->insert($tanggal, $penulis, $judul, $deskripsi, $posting);
        if($result){
            $pesan = 'sukses';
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
            <h2 class="mt-4 mb-4"><i class="fas fa-plus-circle"></i> Tambah Artikel</h2>
            <form action="<?=$_SERVER['REQUEST_URI']; ?>" method="post">
                <div class="form-group">
                    <div class="col-md-3">
                        <label for="tanggal">Tanggal Artikel</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6">
                        <label for="penulis">Nama Penulis</label>
                        <input type="text" name="penulis" class="form-control"
                            placeholder="masukan nama penulis artikel">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="judul">Judul Artikel</label>
                        <input type="text" name="judul" class="form-control" placeholder="masukan judul artikel">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="deskripsi">Deskripsi Artikel</label>
                        <textarea name="deskripsi" class="form-control" row="3"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="posting">Posting</label>
                        <input type="radio" name="posting" value="Tidak" checked> Tidak
                        <input type="radio" name="posting" value="Ya"> Ya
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