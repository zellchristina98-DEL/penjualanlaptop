<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
include 'koneksi.php';

if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode  = trim($_POST['kode_laptop'] ?? $_POST['kode'] ?? '');
    $merk  = trim($_POST['merk'] ?? $_POST['merek'] ?? '');
    $type  = trim($_POST['type'] ?? $_POST['tipe'] ?? '');
    $warna = trim($_POST['warna'] ?? '');
    $harga = trim($_POST['harga'] ?? '');

    if ($kode !== '' && $merk !== '' && $type !== '' && $warna !== '' && $harga !== '') {

        if (!is_numeric($harga)) {
            $response['message'] = "Harga harus berupa angka!";
        } else {
            $checkStmt = $conn->prepare("SELECT kode_laptop FROM laptop WHERE kode_laptop = ?");
            if ($checkStmt) {
                $checkStmt->bind_param("s", $kode);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();

                if ($checkResult->num_rows > 0) {
                    $response['message'] = "Kode Laptop '$kode' sudah terdaftar!";
                } else {
                    // Query INSERT disesuaikan tanpa kolom gambar
                    $insertStmt = $conn->prepare("INSERT INTO laptop (kode_laptop, type, merk, warna, harga) VALUES (?, ?, ?, ?, ?)");
                    if ($insertStmt) {
                        $hargaInt = (int)$harga;
                        $insertStmt->bind_param("ssssi", $kode, $type, $merk, $warna, $hargaInt);

                        if ($insertStmt->execute()) {
                            $response['success'] = true;
                            $response['message'] = "Data Berhasil Disimpan";
                        } else {
                            $response['message'] = "Gagal simpan data ke database: " . $conn->error;
                        }
                        $insertStmt->close();
                    } else {
                        $response['message'] = "Gagal prepare insert: " . $conn->error;
                    }
                }
                $checkStmt->close();
            } else {
                $response['message'] = "Gagal prepare select: " . $conn->error;
            }
        }
    } else {
        $response['message'] = "Semua data wajib diisi";
    }
} else {
    $response['message'] = "Metode request tidak valid";
}

echo json_encode($response);
?>