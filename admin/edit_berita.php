<?php include '../config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berita WHERE id=$id"));

if(isset($_POST['update'])){
    $judul = $_POST['judul']; $isi = $_POST['isi'];
    if($_FILES['thumb']['name'] != ""){ // Jika ganti foto
        unlink("../uploads/".$data['thumb']);
        $foto = $_FILES['thumb']['name'];
        move_uploaded_file($_FILES['thumb']['tmp_name'], "../uploads/".$foto);
        mysqli_query($conn, "UPDATE berita SET judul='$judul', isi='$isi', thumb='$foto' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE berita SET judul='$judul', isi='$isi' WHERE id=$id");
    }
    header("Location: manage_berita.php");
}
?>
<!DOCTYPE html><html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 p-10">
    <form method="POST" enctype="multipart/form-data" class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Edit Berita</h2>
        <input type="text" name="judul" value="<?= $data['judul'] ?>" class="w-full border p-2 mb-4">
        <textarea name="isi" class="w-full border p-2 mb-4 h-40"><?= $data['isi'] ?></textarea>
        <p class="text-xs text-gray-400 mb-2 italic">*Kosongkan jika tidak ingin ganti gambar</p>
        <input type="file" name="thumb" class="mb-4">
        <button name="update" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
    </form>
</body></html>