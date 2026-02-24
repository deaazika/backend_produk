<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama_produk'];
$stok   = $_POST['stok'];
$harga  = $_POST['harga'];

try {
    // Ambil gambar lama dulu
    $stmt_old = $koneksdb->prepare("SELECT gambar FROM produk WHERE id = :id");
    $stmt_old->execute([':id' => $id]);
    $old_data = $stmt_old->fetch(PDO::FETCH_ASSOC);
    $gambar = $old_data['gambar'];

    // Jika ada upload gambar baru
    if (isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != "") {
        $target_dir = "uploads/";
        $nama_file = time() . "_" . basename($_FILES["gambar"]["name"]);
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $nama_file)) {
            $gambar = $nama_file;
        }
    }

    $sql = "UPDATE produk SET nama_produk = :nama, harga = :harga, stok = :stok, gambar = :gambar WHERE id = :id";
    $stmt = $koneksdb->prepare($sql);
    $stmt->execute([':id' => $id, ':nama' => $nama, ':harga' => $harga, ':stok' => $stok, ':gambar' => $gambar]);
    echo json_encode(["status" => "berhasil"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "gagal", "pesan" => $e->getMessage()]);
}
?>