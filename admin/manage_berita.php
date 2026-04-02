<?php include '../config.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

// Tambah Berita
if(isset($_POST['add'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $tgl = date('Y-m-d');
    $foto = $_FILES['thumb']['name'];
    $tmp = $_FILES['thumb']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/".$foto);
    mysqli_query($conn, "INSERT INTO berita VALUES ('', '$judul', '$isi', '$foto', '$tgl')");
    header("Location: manage_berita.php");
}

// Hapus Berita
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT thumb FROM berita WHERE id=$id"));
    unlink("../uploads/".$data['thumb']); // Hapus file di folder
    mysqli_query($conn, "DELETE FROM berita WHERE id=$id");
    header("Location: manage_berita.php");
}
?>
<!DOCTYPE html><html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 p-8">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between mb-6">
            <h2 class="text-2xl font-bold">Kelola Berita</h2>
            <a href="dashboard.php" class="text-orange-600 font-bold">← Kembali</a>
        </div>

        <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md mb-10">
            <input type="text" name="judul" placeholder="Judul Berita" class="w-full border p-2 mb-4 rounded" required>
            <textarea name="isi" placeholder="Isi Berita" class="w-full border p-2 mb-4 rounded h-32" required></textarea>
            <input type="file" name="thumb" class="mb-4" required>
            <button name="add" class="bg-orange-600 text-white px-6 py-2 rounded">Upload Berita</button>
        </form>

        <table class="w-full bg-white rounded shadow">
            <thead><tr class="bg-slate-800 text-white"><th class="p-3">Gambar</th><th class="p-3">Judul</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>
                <?php $res = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($res)): ?>
                <tr class="border-b text-center">
                    <td class="p-3"><img src="../uploads/<?= $row['thumb'] ?>" class="w-20 mx-auto"></td>
                    <td class="p-3"><?= $row['judul'] ?></td>
                    <td class="p-3">
                        <a href="edit_berita.php?id=<?= $row['id'] ?>" class="text-blue-500 mr-2">Edit</a>
                        <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus berita ini?')" class="text-red-500">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body></html>