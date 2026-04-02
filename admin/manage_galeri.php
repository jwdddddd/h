<?php include '../config.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_POST['upload'])){
    // Gunakan mysqli_real_escape_string untuk membersihkan input teks
    $ket = mysqli_real_escape_string($conn, $_POST['ket']); 
    
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    // Pindahkan file ke folder uploads
    move_uploaded_file($tmp, "../uploads/".$foto);
    
    // Jalankan query yang sudah aman
    mysqli_query($conn, "INSERT INTO galeri (foto, ket) VALUES ('$foto', '$ket')");
    
    header("Location: manage_galeri.php");
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM galeri WHERE id=$id"));
    unlink("../uploads/".$d['foto']);
    mysqli_query($conn, "DELETE FROM galeri WHERE id=$id");
    header("Location: manage_galeri.php");
}
?>
<!DOCTYPE html><html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 p-8">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">Kelola Galeri Foto</h2>
        <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow mb-10 grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="ket" placeholder="Keterangan Foto" class="border p-2 rounded" required>
            <input type="file" name="foto" class="p-1" required>
            <button name="upload" class="bg-orange-600 text-white rounded">Upload Foto</button>
        </form>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php $res = mysqli_query($conn, "SELECT * FROM galeri");
            while($row = mysqli_fetch_assoc($res)): ?>
            <div class="bg-white p-2 rounded shadow relative group">
                <img src="../uploads/<?= $row['foto'] ?>" class="h-40 w-full object-cover rounded">
                <p class="text-xs mt-2"><?= $row['ket'] ?></p>
                <a href="?hapus=<?= $row['id'] ?>" class="absolute top-2 right-2 bg-red-600 text-white p-1 rounded opacity-0 group-hover:opacity-100 transition" onclick="return confirm('Hapus foto?')">Hapus</a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body></html>