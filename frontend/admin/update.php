<?php
include '../config/koneksi.php';

$id = $_POST['id'];
$name = $_POST['name'];
$desc = $_POST['description'];
$old_image = $_POST['old_image'];

$image = $_FILES['image']['name'];

if($image != ""){
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/".$image);

    // hapus gambar lama
    if($old_image != ""){
        unlink("../uploads/".$old_image);
    }

    mysqli_query($conn, "UPDATE projects SET 
        name='$name',
        description='$desc',
        image='$image'
        WHERE id=$id");

} else {
    mysqli_query($conn, "UPDATE projects SET 
        name='$name',
        description='$desc'
        WHERE id=$id");
}

header("Location: index.php");