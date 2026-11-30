<?php
include 'koneksi.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_kredit  = $_POST['kode_kredit'] ?? '';
    $ktp          = $_POST['ktp'] ?? '';
    $kode_laptop  = $_POST['kode_laptop'] ?? '';
    $tanggal      = $_POST['tanggal_kredit'] ?? '';
    $bayar_kredit = $_POST['bayar_kredit'] ?? '';
    $tenor        = $_POST['tenor'] ?? '';
    $totalcicil   = $_POST['cicilan'] ?? '';
    $path_ktp     = $_POST['path_ktp'] ?? $_POST['path_KTP'] ?? '';
    $path_slip    = $_POST['path_slip'] ?? $_POST['path_Slip'] ?? '';

    if ($kode_kredit !== '' && $ktp !== '' && $kode_laptop !== '' && $tanggal !== '' && $bayar_kredit !== '' && $tenor !== '' && $totalcicil !== '') {
        
        $stmt = $conn->prepare("INSERT INTO kredit 
         (kode_kredit, ktp, kode_laptop, tanggal_kredit, bayar_kredit, tenor, totalcicil, path_KTP, path_Slip) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssssiiss", $kode_kredit, $ktp, $kode_laptop, $tanggal, $bayar_kredit, $tenor, $totalcicil, $path_ktp, $path_slip);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Data berhasil disimpan";
        } else {
            $response['message'] = "Gagal simpan: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response['message'] = "Semua data wajib diisi";
    }
}
echo json_encode($response);
?>