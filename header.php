<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahabat Lukman Al-Hakim</title>

    <link rel="icon" type="image/png" href="uploads/logo.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white text-gray-800 flex flex-col min-h-screen">

<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        
        <a href="index.php" class="flex items-center space-x-3 group">
            <img src="uploads/logo.png" alt="Logo SLH" class="h-10 md:h-12 w-auto object-contain">
            
            <div class="flex flex-col leading-tight">
                <span class="text-xl md:text-2xl font-bold text-green-600 tracking-tight">SLH <span class="text-gray-700 font-extrabold"></span></span>
                <span class="text-[10px] md:text-xs text-gray-400 font-medium uppercase tracking-widest group-hover:text-orange-400 transition">Sahabat Lukman Al-Hakim</span>
            </div>
        </a>
        
        <button id="menu-btn" class="block md:hidden text-gray-700 focus:outline-none p-2 rounded-lg hover:bg-gray-100 transition">
            <i class="fas fa-bars text-2xl"></i>
        </button>

        <div class="hidden md:flex space-x-8 font-semibold items-center">
            <a href="index.php" class="text-gray-600 hover:text-orange-500 transition">Home</a>
            <a href="about.php" class="text-gray-600 hover:text-orange-500 transition">About</a>
            <a href="galeri.php" class="text-gray-600 hover:text-orange-500 transition">Galeri</a>
            <a href="berita.php" class="text-gray-600 hover:text-orange-500 transition">Berita</a>
            <a href="https://forms.gle/WTRb2naANGRJZQsUA" target="_blank" class="bg-orange-500 text-white px-6 py-2 rounded-full hover:bg-orange-600 transition shadow-md hover:shadow-orange-200">PPDB</a>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-6 py-6 space-y-4 shadow-xl animate-fade-in-down">
        <a href="index.php" class="block text-gray-700 hover:text-orange-500 font-semibold border-b border-gray-50 pb-2">Home</a>
        <a href="about.php" class="block text-gray-700 hover:text-orange-500 font-semibold border-b border-gray-50 pb-2">About</a>
        <a href="galeri.php" class="block text-gray-700 hover:text-orange-500 font-semibold border-b border-gray-50 pb-2">Galeri</a>
        <a href="berita.php" class="block text-gray-700 hover:text-orange-500 font-semibold border-b border-gray-50 pb-2">Berita</a>
        <a href="https://forms.gle/WTRb2naANGRJZQsUA" target="_blank" class="block bg-orange-500 text-white text-center px-5 py-3 rounded-xl font-bold">Daftar PPDB</a>
    </div>
</nav>


<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>