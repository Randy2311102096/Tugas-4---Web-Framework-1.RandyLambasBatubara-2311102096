<?php
class Lat1Controller {
    
    // Method untuk latihan 1
    public function index() {
        $data["nama"] = "Agus";
        $data["asal"] = "Bandung";
        
        // Memanggil file view
        include 'v_latihan1.php';
    }

    // Method untuk latihan 2 (Daftar Mahasiswa)
    public function method2() {
        $data['title'] = "Daftar Mahasiswa";
        $data['daf_mhs'] = array(
            array("nama" => "Agus", "asal" => "Bandung"),
            array("nama" => "Budi", "asal" => "Jakarta"),
            array("nama" => "Roni", "asal" => "Surabaya")
        );

        // Memanggil file view
        include 'v_latihan2.php';
    }
}