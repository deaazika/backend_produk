<?php
// uploads.php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header('Content-Type: application/json; charset=utf-8');

// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$database = "produk";

$koneksi = new mysqli($host, $user, $pass, $database);

if ($koneksi->connect_error) {
    die(json_encode(["pesan" => "Koneksi Gagal: " . $koneksi->connect_error]));
}

// 1. Ambil data teks dari $_POST
$nama_produk = $_POST['nama_produk'] ?? '';
$stok = $_POST['stok'] ?? '';
$harga = $_POST['harga'] ?? '';
$gambar_name = "";

// 2. Cek apakah ada file gambar yang dikirim
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    
    // Buat folder 'uploads' jika belum ada
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Ambil ekstensi file dan buat nama unik agar tidak tertimpa
    $file_extension = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
    $gambar_name = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $gambar_name;

    // Pindahkan file dari temporary ke folder tujuan
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
        // Jika berhasil upload file, masukkan data ke database
        $sql = "INSERT INTO produk (nama_produk, harga, stok, gambar) 
                VALUES ('$nama_produk', '$harga', '$stok', '$gambar_name')";
        
        if ($koneksi->query($sql)) {
            echo json_encode([
                "status" => "berhasil",
                "pesan" => "Data dan gambar berhasil disimpan",
                "file" => $gambar_name
            ]);
        } else {
            echo json_encode(["status" => "gagal", "pesan" => "Gagal simpan ke database: " . $koneksi->error]);
        }
    } else {
        echo json_encode(["status" => "gagal", "pesan" => "Gagal memindahkan file"]);
    }
} else {
    echo json_encode(["status" => "gagal", "pesan" => "Tidak ada file yang diunggah atau terjadi error pada file"]);
}

$koneksi->close();
?>