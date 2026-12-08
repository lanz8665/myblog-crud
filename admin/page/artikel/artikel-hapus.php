<?php
    require_once('../model/Artikel.php');
    $id = $_GET['id'];
    $artikel = new Artikel();

    $result = $artikel->delete($id);
    if($result){
        $pesan = 'deleted';
    }else{
        $pesan = 'gagal';
    }
    header('location: ../admin/dashboard.php?modul=artikel&page=artikel-daftar&pesan='.$pesan);
    exit;

?>