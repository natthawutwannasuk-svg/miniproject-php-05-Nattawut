<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = $_POST['item_name'];
    $type_id = $_POST['type_id'];
    $item_description = $_POST['item_description'];
    $item_image = $_POST['item_image'];

    $sql = "INSERT INTO items (item_name, type_id, item_description, item_image) 
            VALUES ('$item_name', '$type_id', '$item_description', '$item_image')";

    if (mysqli_query($conn_doraemon, $sql)) {
        header("Location: ../index.php");
    } else {
        echo "เกิดข้อผิดพลาด: " . mysqli_error($conn_doraemon);
    }
}
?>