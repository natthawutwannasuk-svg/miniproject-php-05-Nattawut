<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $item_name = $_POST['item_name'];
    $type_id = $_POST['type_id'];
    $item_description = $_POST['item_description'];
    $item_image = $_POST['item_image'];

    $sql = "UPDATE items SET 
            item_name = '$item_name', 
            type_id = '$type_id', 
            item_description = '$item_description', 
            item_image = '$item_image' 
            WHERE item_id = '$item_id'";

    if (mysqli_query($conn_doraemon, $sql)) {
        header("Location: ../index.php");
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดต: " . mysqli_error($conn_doraemon);
    }
}
?>