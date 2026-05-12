<?php 
include 'config/koneksi.php';
include 'partials/navbar.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
</head>

<body class="bg-gray-100">

<div class="p-10">
    <h1 class="text-3xl font-bold mb-6 text-center" data-aos="fade-down">
        My Portfolio
    </h1>

    <div class="grid md:grid-cols-3 gap-8">

    <?php
    $data = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");

    while($row = mysqli_fetch_assoc($data)){
    ?>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition duration-300"
             data-aos="fade-up">

            <?php if($row['image']) { ?>
                <img src="uploads/<?= $row['image'] ?>" 
                     class="w-full h-48 object-cover">
            <?php } ?>

            <div class="p-5">
                <h2 class="font-bold text-xl mb-2"><?= $row['name'] ?></h2>

                <p class="text-gray-600 text-sm">
                    <?= substr($row['description'],0,100) ?>...
                </p>

                <a href="detail.php?id=<?= $row['id'] ?>" 
                   class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded">
                   Lihat Detail
                </a>
            </div>

        </div>

    <?php } ?>

    </div>
</div>

<script>
AOS.init();
</script>

</body>
</html>