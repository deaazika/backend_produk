<?php
include 'koneksi.php';

$nama   = $_POST['nama_produk'];
$stok   = $_POST['stok'];
$harga  = $_POST['harga'];
$gambar = "";

if (isset($_FILES['gambar']['name'])) {
    $target_dir = "uploads/";
    $nama_file = time() . "_" . basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . $nama_file;

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        $gambar = $nama_file;
    }
}

try {
    $sql = "INSERT INTO produk (nama_produk, harga, stok, gambar) VALUES (:nama, :harga, :stok, :gambar)";
    $stmt = $koneksdb->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':harga' => $harga,
        ':stok' => $stok,
        ':gambar' => $gambar
    ]);
    echo json_encode(["status" => "berhasil"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "gagal", "pesan" => $e->getMessage()]);
}
?>