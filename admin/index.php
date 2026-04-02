<?php include '../config.php';
if(isset($_POST['login'])){
    $u = $_POST['user']; $p = $_POST['pass'];
    $res = mysqli_query($conn, "SELECT * FROM admin WHERE user='$u'");
    $row = mysqli_fetch_assoc($res);
    if($row && password_verify($p, $row['pass'])){
        $_SESSION['admin'] = true; header("Location: dashboard.php");
    } else { $err = "Login Gagal!"; }
}
?>
<!DOCTYPE html><html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 flex h-screen items-center justify-center">
    <form method="POST" class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-orange-600">Admin Login</h2>
        <?php if(isset($err)) echo "<p class='text-red-500 mb-4'>$err</p>"; ?>
        <input type="text" name="user" placeholder="Username" class="w-full p-2 border mb-4 rounded">
        <input type="password" name="pass" placeholder="Password" class="w-full p-2 border mb-4 rounded">
        <button name="login" class="w-full bg-orange-500 text-white p-2 rounded hover:bg-orange-600">Login</button>
    </form>
</body></html>