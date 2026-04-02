<?php include 'header.php'; include 'config.php'; ?>

<section class="bg-slate-900 py-16 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 rounded-full -mr-32 -mt-32"></div>
    <div class="container mx-auto px-6 relative z-10">
        <h1 class="text-4xl font-bold mb-2 text-orange-500">Kabar Isykariman</h1>
        <p class="text-gray-400">Update informasi terbaru mengenai program dan prestasi sekolah.</p>
    </div>
</section>

<section class="py-16 container mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM berita ORDER BY tgl DESC");
        if(mysqli_num_rows($res) > 0) {
            while($b = mysqli_fetch_array($res)): ?>
            <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:border-orange-300 transition group">
                <div class="relative overflow-hidden">
                    <img src="uploads/<?php echo $b['thumb']; ?>" class="w-full h-52 object-cover">
                    <div class="absolute top-4 left-4 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                        <?php echo date('d M Y', strtotime($b['tgl'])); ?>
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-orange-600 transition">
                        <?php echo $b['judul']; ?>
                    </h2>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        <?php echo substr(strip_tags($b['isi']), 0, 120); ?>...
                    </p>
                    <a href="detail_berita.php?id=<?php echo $b['id']; ?>" class="inline-flex items-center text-orange-600 font-bold hover:text-orange-700">
                        Baca Selengkapnya 
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </article>
        <?php endwhile; 
        } else {
            echo "<p class='col-span-full text-center text-gray-400 italic'>Belum ada berita yang diterbitkan.</p>";
        } ?>
    </div>
</section>

<?php include 'footer.php'; ?>