<?php
    include 'connectdb.php';
    $id = $_GET['id'];
    $sql = "DELETE FROM author WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: author_list.php"); // ลบเสร็จให้กลับไปหน้าเดิม
    }else{
        echo "ไม่สามารถลบได้: " . mysqli_error($conn);
    }
    mysqli_close($conn);
?>