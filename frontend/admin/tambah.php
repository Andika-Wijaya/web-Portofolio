<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-6 rounded-2xl shadow-lg">
    <h2 class="text-xl font-bold mb-4">Tambah Project</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name" placeholder="Nama Project"
            class="border p-3 w-full mb-3 rounded" required>

        <textarea name="description" placeholder="Deskripsi"
            class="border p-3 w-full mb-3 rounded"></textarea>

        <input type="file" name="image"
            class="border p-2 w-full mb-3 rounded">

        <button name="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">
            Simpan
        </button>

    </form>
</div>

</body>
</html>

<?php
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $desc = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    

    move_uploaded_file($tmp, "../uploads/".$image);

    mysqli_query($conn, "INSERT INTO projects (name, description, image) 
    VALUES ('$name','$desc','$image')");

    header("Location: index.php");
}
?>