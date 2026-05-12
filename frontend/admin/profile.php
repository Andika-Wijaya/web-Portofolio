<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-4">Edit Profil</h2>

    <form action="update_profile.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="old_photo" value="<?= $row['photo'] ?>">

        <input type="text" name="name" value="<?= $row['name'] ?>" 
            class="w-full border p-2 mb-3">

        <textarea name="bio" class="w-full border p-2 mb-3"><?= $row['bio'] ?></textarea>

        <?php if($row['photo']) { ?>
            <img src="../uploads/<?= $row['photo'] ?>" class="w-32 mb-3 rounded-full">
        <?php } ?>

        <input type="file" name="photo" class="mb-3">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Update Profil
        </button>

    </form>

</div>

</body>
</html>