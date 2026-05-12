<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

// HITUNG DATA
$total_project = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM projects"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
  
<!-- NAVBAR -->
<div class="bg-blue-600 text-white p-4 flex justify-between items-center shadow">
    <h1 class="text-xl font-bold">Admin Panel</h1>

    <div class="flex gap-3">
        <a href="profile.php" class="bg-white text-blue-600 px-3 py-1 rounded">Profil</a>
        <a href="logout.php" class="bg-red-500 px-3 py-1 rounded">Logout</a>
    </div>
</div>

<div class="p-6">

    <!-- STATISTIK -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow text-center">
            <h2 class="text-gray-500">Total Project</h2>
            <p class="text-3xl font-bold text-blue-600">
                <?= $total_project ?>
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow text-center">
            <h2 class="text-gray-500">Status Website</h2>
            <p class="text-3xl font-bold text-green-500">
                Online
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow text-center">
            <h2 class="text-gray-500">Admin</h2>
            <p class="text-2xl font-bold">
                Andika
            </p>
        </div>

    </div>

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Data Portfolio</h2>
        <a href="tambah.php" class="bg-green-500 text-white px-4 py-2 rounded shadow">
            + Tambah Project
        </a>
    </div>

    <!-- DATA PROJECT -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <?php
    $data = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");

    while($row = mysqli_fetch_assoc($data)){
    ?>

        <div class="bg-white rounded-xl shadow overflow-hidden hover:scale-105 transition duration-300">

            <?php if($row['image']) { ?>
                <img src="../uploads/<?= $row['image'] ?>" 
                     class="w-full h-48 object-cover">
            <?php } ?>

            <div class="p-4">
                <h3 class="font-bold text-lg"><?= $row['name'] ?></h3>
                <p class="text-gray-600 text-sm">
                    <?= substr($row['description'],0,80) ?>...
                </p>

                <div class="mt-4 flex gap-2">
                    <a href="edit.php?id=<?= $row['id'] ?>" 
                       class="bg-yellow-400 px-3 py-1 rounded text-sm">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $row['id'] ?>" 
                       class="bg-red-500 text-white px-3 py-1 rounded text-sm"
                       onclick="return confirm('Yakin hapus?')">
                        Hapus
                    </a>
                </div>
            </div>

        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>