<?php 
include 'config/koneksi.php';
include 'partials/navbar.php';

if(!isset($_GET['id'])){
    echo "Project tidak ditemukan!";
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM projects WHERE id='$id'");
$project = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Project</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-4xl mx-auto p-10">

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden" data-aos="zoom-in">

        <?php if($project['image']) { ?>
            <img src="uploads/<?= $project['image'] ?>" 
                 class="w-full h-96 object-cover">
        <?php } ?>

        <div class="p-6">

            <h1 class="text-3xl font-bold mb-4">
                <?= $project['name'] ?>
            </h1>

            <p class="text-gray-700 mb-6">
                <?= $project['description'] ?>
            </p>

            <a href="portfolio.php" 
               class="bg-blue-600 text-white px-4 py-2 rounded">
               ← Kembali
            </a>

        </div>

    </div>

</div>

<script>
AOS.init();
</script>

</body>
</html>