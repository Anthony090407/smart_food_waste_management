<?php
include 'db_connect.php';
$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['id'])){
    $id = intval($data['id']);
    $sql = "UPDATE donations SET status='completed' WHERE id=$id";
    if($conn->query($sql)){
        echo "success";
    } else {
        echo "error";
    }
}

$conn->close();
