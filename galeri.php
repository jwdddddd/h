<?php include 'header.php'; include 'config.php'; ?>

<section class="bg-orange-50 py-12">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold text-slate-800 mb-2">Galeri Kegiatan</h1>
        <div class="h-1 w-20 bg-orange-500 mx-auto rounded-full"></div>
        <p class="text-gray-600 mt-4">Dokumentasi aktivitas dan keceriaan santri di STP Isykariman</p>
    </div>
</section>

<section class="py-16 container mx-auto px-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC");
        if(mysqli_num_rows($res) > 0) {
            while($d = mysqli_fetch_array($res)): ?>
            <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                <div class="relative overflow-hidden">
                    <img src="uploads/<?php echo $d['foto']; ?>" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <p class="text-white text-sm italic"><?php echo $d['ket']; ?></p>
                    </div>
                </div>
                <div class="p-4 border-t border-orange-100">
                    <p class="text-slate-700 font-medium text-center"><?php echo $d['ket']; ?></p>
                </div>
            </div>
        <?php endwhile; 
        } else {
            echo "<p class='col-span-full text-center text-gray-400 italic'>Belum ada foto galeri.</p>";
        } ?>
    </div>
</section>

<?php include 'footer.php'; ?>