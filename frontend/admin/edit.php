<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM projects WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-4">Edit Project</h2>

    <form action="update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="old_image" value="<?= $row['image'] ?>">

        <input type="text" name="name" value="<?= $row['name'] ?>" 
            class="w-full border p-2 mb-3" placeholder="Nama Project" required>

        <textarea name="description" 
            class="w-full border p-2 mb-3" placeholder="Deskripsi"><?= $row['description'] ?></textarea>

        <!-- Preview -->
        <?php if($row['image']) { ?>
            <img src="../uploads/<?= $row['image'] ?>" class="w-full h-40 object-cover mb-3">
        <?php } ?>

        <input type="file" name="image" class="mb-3">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>

</body>
</html>