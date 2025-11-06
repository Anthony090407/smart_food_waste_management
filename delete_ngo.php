<?php
// delete_ngo.php
$data = json_decode(file_get_contents("php://input"), true);
if(!isset($data['id'])) { echo 'error'; exit; }

$conn = new mysqli('localhost', 'root', '', 'smartfooddb');
if ($conn->connect_error) { die('error'); }

$id = intval($data['id']);
$sql = "DELETE FROM ngos WHERE id = $id";
if($conn->query($sql)) {
    echo 'success';
} else {
    echo 'error';
}

$conn->close();
?>
