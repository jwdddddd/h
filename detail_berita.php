<?php include 'header.php'; include 'config.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id");
$b = mysqli_fetch_assoc($query);
?>
<div class="container mx-auto px-6 py-12">
    <div class="max-w-3xl mx-auto">
        <a href="berita.php" class="text-orange-500 font-bold mb-4 inline-block">← Kembali ke Berita</a>
        <img src="uploads/<?= $b['thumb'] ?>" class="w-full h-96 object-cover rounded-2xl shadow-lg mb-8">
        <span class="text-gray-500 text-sm italic"><?= date('d F Y', strtotime($b['tgl'])) ?></span>
        <h1 class="text-4xl font-bold text-slate-800 my-4"><?= $b['judul'] ?></h1>
        <div class="text-gray-700 leading-relaxed text-lg whitespace-pre-line">
            <?= nl2br($b['isi']) ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>