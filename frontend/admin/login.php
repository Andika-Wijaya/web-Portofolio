<?php
session_start();
include '../config/koneksi.php';

$error = "";

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if($user){
        if(password_verify($password, $user['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "User tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow w-80">
    <h2 class="text-xl font-bold mb-4 text-center">Login Admin</h2>

    <?php if($error){ ?>
        <p class="text-red-500 mb-3"><?= $error ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"
            class="w-full mb-3 p-2 border rounded" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full mb-3 p-2 border rounded" required>

        <button name="login"
            class="w-full bg-blue-600 text-white p-2 rounded">
            Login
        </button>
    </form>
</div>

</body>
</html>