<?php
require_once('Connection.php');

class Artikel extends Connection{

    private $conn;
    private $table = 'artikel';

    public function __construct(){
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getAll(){
        $sql = "SELECT * FROM {$this->table}";

        $result = $this->conn->query($sql);

        $data = array();

        if($result->num_rows > 0){            
            while($row = $result->fetch_assoc()){
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getById($id){
        $sql = "SELECT * FROM {$this->table} WHERE id='{$id}'";
        $query = $this->conn->query($sql);
        $result = $query->fetch_array();

        return $result;        
    }

    public function insert($tanggal, $penulis, $judul, $deskripsi, $posting){
        $query = $this->conn->prepare("INSERT INTO artikel(judul, deskripsi, tanggal, penulis, posting) VALUES(?,?,?,?,?)");
        $query->bind_param("sssss", $judul, $deskripsi, $tanggal, $penulis, $posting);
        $result = $query->execute();
        return $result;
    }    

    public function update($id, $tanggal, $penulis, $judul, $deskripsi, $posting){
        $query = $this->conn->prepare("
            UPDATE artikel 
            SET judul = ?, deskripsi = ?, tanggal = ?, penulis = ?, posting= ?
            WHERE id = ?
        ");

        // 6 parameter: 4 string + 1 integer (id)
        $query->bind_param("sssssi", $judul, $deskripsi, $tanggal, $penulis, $posting, $id);

        $result = $query->execute();
        return $result;
    }

    #delete
    public function delete($id){
        $sql = "DELETE FROM {$this->table} WHERE id = '$id'";
        return $this->conn->query($sql);
    }
}

// $artikel = new Artikel();
// var_dump($artikel->getAll());