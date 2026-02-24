<?php
include 'koneksi.php';
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: *");
header('Content-Type: application/json; charset=utf-8');

$id = $_POST['id'];

try {
    $sql = "DELETE FROM produk WHERE id = :id";
    $stmt = $koneksdb->prepare($sql);
    $stmt->execute([':id' => $id]);
    echo json_encode(["status" => "berhasil"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "gagal", "pesan" => $e->getMessage()]);
}
?>