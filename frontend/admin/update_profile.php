<?php
include '../config/koneksi.php';

$id = $_POST['id'];
$name = $_POST['name'];
$bio = $_POST['bio'];
$old_photo = $_POST['old_photo'];

$photo = $_FILES['photo']['name'];

if($photo != ""){
    $tmp = $_FILES['photo']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/".$photo);

    if($old_photo != ""){
        unlink("../uploads/".$old_photo);
    }

    mysqli_query($conn, "UPDATE profile SET 
        name='$name',
        bio='$bio',
        photo='$photo'
        WHERE id=$id");

} else {
    mysqli_query($conn, "UPDATE profile SET 
        name='$name',
        bio='$bio'
        WHERE id=$id");
}

header("Location: profile.php");