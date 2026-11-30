<?php
header('Content-Type: application/json');
include 'koneksi.php';

$sql = "SELECT * FROM laptop";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>