<?php 
include 'koneksi.php';

// Mencegah warning jika diakses langsung tanpa POST
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

$response = array();

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $response['success'] = true;
    $response['level'] = intval($row['level']); // Sesuaikan dengan nama kolom level di database kamu
    $response['message'] = "Login Berhasil";
} else {
    $response['success'] = false;
    $response['message'] = "Username atau Password salah"; // Memperbaiki typo 'meesage' menjadi 'message'
}

echo json_encode($response);
?>