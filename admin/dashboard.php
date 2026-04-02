<?php include '../config.php';
if(!isset($_SESSION['admin'])) header("Location: index.php"); ?>
<!DOCTYPE html><html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <div class="w-64 bg-slate-900 h-screen text-white p-6 sticky top-0">
            <h2 class="text-2xl font-bold text-orange-500 mb-8">Admin STP</h2>
            <nav class="space-y-4">
                <a href="dashboard.php" class="block p-2 bg-orange-600 rounded">Dashboard</a>
                <a href="manage_berita.php" class="block p-2 hover:bg-gray-700 rounded">Kelola Berita</a>
                <a href="manage_galeri.php" class="block p-2 hover:bg-gray-700 rounded">Kelola Galeri</a>
                <a href="logout.php" class="block p-2 text-red-400 hover:text-red-300">Logout</a>
            </nav>
        </div>
        <div class="flex-1 p-10">
            <h1 class="text-3xl font-bold mb-4">Selamat Datang, Admin</h1>
            <p class="text-gray-600">Silakan pilih menu di samping untuk mengelola konten website.</p>
        </div>
    </div>
</body></html>