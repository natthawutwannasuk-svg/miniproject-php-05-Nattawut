<?php
require_once 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM items WHERE item_id = '$id'";

    if (mysqli_query($conn_doraemon, $sql)) {
        header("Location: ../index.php");
    } else {
        echo "เกิดข้อผิดพลาดในการลบ: " . mysqli_error($conn_doraemon);
    }
}
?>