<?php
$heroCovers = array_slice($featured, 0, 3);
while (count($heroCovers) < 3) {
    $heroCovers[] = ['id' => null, 'title' => 'Publikasi DPR RI', 'cover_url' => null];
}

$fieldsCount = count($subjectsByField);
$subjectIcons = [
    'Hukum' => 'scale',
    'Politik' => 'vote',
    'Pemerintahan' => 'landmark',
    'Kebijakan Publik' => 'file-text',
    'Sosial' => 'users-round',
    'Ekonomi' => 'trending-up',
];
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page grid items-center gap-14 py-14 lg:grid-cols-12 lg:gap-10 lg:py-20">
        <div class="lg:col-span-6">
            <div class="flex items-center gap-3">
                <span class="h-px w-8 bg-accent-600"></span>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-accent-700">
                    Sistem Pendukung Keputusan · TOPSIS
                </p>
            </div>

            <h1 class="display-title mt-6 text-[40px] leading-[1.06] sm:text-[48px] lg:text-[56px]">
                Temukan publikasi DPR RI yang <em class="font-normal italic text-accent-700">tepat</em> untuk minat akademik Anda.
            </h1>

            <p class="mt-6 max-w-xl text-[15px] leading-7 text-slate-600">
                Pustaka DPR membantu mahasiswa menelusuri koleksi e-book resmi DPR RI, memilih bidang minat,
                dan memperoleh urutan rekomendasi yang dihitung secara transparan dengan metode TOPSIS.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?= url('/jelajahi') ?>" class="btn btn-primary btn-lg">
                    <i data-lucide="book-open" class="h-4 w-4"></i>
                    Jelajahi Koleksi
                </a>
                <a href="<?= url(auth_check() && is_student() ? '/rekomendasi' : '/register') ?>" class="btn btn-secondary btn-lg">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    Mulai Rekomendasi
                </a>
            </div>

            <dl class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-slate-200 pt-6">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Koleksi</dt>
                    <dd class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= (int) $totalEbooks ?> <span class="text-sm font-sans text-slate-500">e-book</span></dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Bidang minat</dt>
                    <dd class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= $fieldsCount ?> <span class="text-sm font-sans text-slate-500">bidang</span></dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Kriteria</dt>
                    <dd class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= (int) $totalCriteria ?> <span class="text-sm font-sans text-slate-500">kriteria</span></dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-6">
            <div class="grid grid-cols-12 items-end gap-2.5 sm:gap-4">
                <div class="col-span-4 translate-y-6">
                    <div class="cover-frame shadow-card">
                        <?php if (!empty($heroCovers[0]['cover_url'])): ?>
                            <img src="<?= e($heroCovers[0]['cover_url']) ?>" alt="Sampul <?= e($heroCovers[0]['title']) ?>" data-cover>
                        <?php else: ?>
                            <img src="<?= asset('assets/images/cover-placeholder.svg') ?>" alt="Sampul belum tersedia">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-span-5">
                    <div class="cover-frame border-slate-300 shadow-lift">
                        <?php if (!empty($heroCovers[1]['cover_url'])): ?>
                            <img src="<?= e($heroCovers[1]['cover_url']) ?>" alt="Sampul <?= e($heroCovers[1]['title']) ?>" data-cover>
                        <?php else: ?>
                            <img src="<?= asset('assets/images/cover-placeholder.svg') ?>" alt="Sampul belum tersedia">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-span-3 translate-y-10">
                    <div class="cover-frame shadow-card">
                        <?php if (!empty($heroCovers[2]['cover_url'])): ?>
                            <img src="<?= e($heroCovers[2]['cover_url']) ?>" alt="Sampul <?= e($heroCovers[2]['title']) ?>" data-cover>
                        <?php else: ?>
                            <img src="<?= asset('assets/images/cover-placeholder.svg') ?>" alt="Sampul belum tersedia">
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-14 flex items-start gap-3 border-t border-slate-200 pt-5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-slate-200 bg-white text-navy-800">
                    <i data-lucide="scale" class="h-4 w-4"></i>
                </span>
                <p class="text-xs leading-5 text-slate-500">
                    <span class="font-medium text-navy-900">Penilaian yang transparan.</span>
                    Setiap e-book dinilai terhadap delapan kriteria penelitian, lalu diperingkat menggunakan
                    nilai preferensi TOPSIS yang dapat ditelusuri kembali.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-slate-200 bg-white">
    <div class="container-page grid grid-cols-2 gap-y-6 py-6 sm:grid-cols-4">
        <div class="sm:border-r sm:border-slate-200 sm:px-2">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Publikasi</p>
            <p class="mt-1 font-serif text-xl font-medium text-navy-900"><?= (int) $totalEbooks ?> e-book</p>
        </div>
        <div class="sm:border-r sm:border-slate-200 sm:px-6">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Bidang kajian</p>
            <p class="mt-1 font-serif text-xl font-medium text-navy-900"><?= (int) $totalSubjects ?> subbidang</p>
        </div>
        <div class="border-t border-slate-200 pt-4 sm:border-t-0 sm:px-6 sm:pt-0">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Metode</p>
            <p class="mt-1 font-serif text-xl font-medium text-navy-900">TOPSIS</p>
        </div>
        <div class="border-t border-slate-200 pt-4 sm:px-6 sm:pt-0">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Sumber</p>
            <p class="mt-1 font-serif text-xl font-medium text-navy-900">E-Media DPR RI</p>
        </div>
    </div>
</section>

<section class="container-page py-16 lg:py-20">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-2xl">
            <p class="eyebrow">Koleksi</p>
            <h2 class="display-title mt-3 text-3xl sm:text-4xl">Publikasi pilihan</h2>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                Sebagian publikasi terbaru dan relevan dari portal e-media DPR RI.
                Anda dapat menelusuri seluruh koleksi pada halaman katalog.
            </p>
        </div>
        <a href="<?= url('/jelajahi') ?>" class="inline-flex items-center gap-1.5 text-sm font-medium text-accent-700 hover:text-accent-600">
            Lihat semua koleksi
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
    </div>

    <?php if ($featured === []): ?>
        <div class="mt-10 rounded-lg border border-dashed border-slate-300 p-10 text-center">
            <i data-lucide="book-open" class="mx-auto h-8 w-8 text-slate-300"></i>
            <p class="mt-3 text-sm text-slate-500">Koleksi e-book belum tersedia.</p>
        </div>
    <?php else: ?>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($featured as $ebook): ?>
                <?php $showDescription = true; require base_path('resources/views/partials/ebook-card.php'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="border-y border-slate-200 bg-paper">
    <div class="container-page py-16 lg:py-20">
        <div class="max-w-2xl">
            <p class="eyebrow">Bidang kajian</p>
            <h2 class="display-title mt-3 text-3xl sm:text-4xl">Telusuri berdasarkan bidang</h2>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                Pilih bidang yang paling dekat dengan topik penelitian atau tugas akademik Anda.
            </p>
        </div>

        <div class="mt-10 grid gap-10 lg:grid-cols-2">
            <?php foreach ($subjectsByField as $field => $subjects): ?>
                <div>
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <h3 class="font-serif text-xl font-medium text-navy-900"><?= e($field) ?></h3>
                        <span class="text-[11px] font-medium uppercase tracking-[0.1em] text-slate-400">
                            <?= count($subjects) ?> subbidang
                        </span>
                    </div>

                    <div class="mt-4 space-y-2.5">
                        <?php foreach ($subjects as $subject): ?>
                            <a href="<?= url('/jelajahi?subject=' . (int) $subject['id']) ?>"
                               class="group flex items-center gap-3.5 rounded-md border border-slate-200 bg-white p-3.5 transition hover:border-slate-300 hover:shadow-card">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-navy-50 text-navy-700">
                                    <i data-lucide="<?= e($subjectIcons[$subject['name']] ?? 'book-open') ?>" class="h-[18px] w-[18px]"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-medium text-navy-900"><?= e($subject['name']) ?></span>
                                    <span class="mt-0.5 block text-xs text-slate-500"><?= (int) $subject['ebook_count'] ?> e-book terkait</span>
                                </span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-slate-300 transition group-hover:text-accent-600"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="container-page py-16 lg:py-20">
    <div class="max-w-2xl">
        <p class="eyebrow">Alur rekomendasi</p>
        <h2 class="display-title mt-3 text-3xl sm:text-4xl">Bagaimana rekomendasi bekerja</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500">
            Empat langkah sederhana, dengan perhitungan yang dapat diverifikasi dan riwayat yang tersimpan.
        </p>
    </div>

    <div class="mt-10 grid gap-y-8 sm:grid-cols-2 lg:grid-cols-4 lg:divide-x lg:divide-slate-200">
        <?php
        $steps = [
            ['icon' => 'compass', 'title' => 'Pilih minat', 'text' => 'Tentukan bidang dan subbidang kajian yang relevan dengan kebutuhan akademik Anda.'],
            ['icon' => 'clipboard-list', 'title' => 'Data disiapkan', 'text' => 'Sistem menyusun matriks keputusan dari nilai kriteria setiap e-book.'],
            ['icon' => 'chart-no-axes-combined', 'title' => 'TOPSIS menghitung', 'text' => 'Normalisasi, pembobotan, solusi ideal, jarak, dan nilai preferensi dihitung di server.'],
            ['icon' => 'book-open', 'title' => 'Baca hasilnya', 'text' => 'Lihat peringkat, nilai preferensi, dan seluruh tahapan perhitungan secara transparan.'],
        ];
        ?>
        <?php foreach ($steps as $index => $step): ?>
            <div class="lg:px-6 <?= $index === 0 ? 'lg:pl-0' : '' ?> <?= $index === count($steps) - 1 ? 'lg:pr-0' : '' ?>">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 bg-white text-navy-800">
                        <i data-lucide="<?= e($step['icon']) ?>" class="h-4 w-4"></i>
                    </span>
                    <span class="font-serif text-sm font-medium text-slate-400">0<?= $index + 1 ?></span>
                </div>
                <h3 class="mt-4 font-serif text-xl font-medium text-navy-900"><?= e($step['title']) ?></h3>
                <p class="mt-2 text-sm leading-6 text-slate-500"><?= e($step['text']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="border-t border-slate-200 bg-white">
    <div class="container-page grid gap-12 py-16 lg:grid-cols-12 lg:py-20">
        <div class="lg:col-span-5">
            <p class="eyebrow">Tentang platform</p>
            <h2 class="display-title mt-3 text-3xl sm:text-4xl">Dibangun untuk penelitian yang lebih terarah.</h2>
            <p class="mt-5 font-serif text-lg leading-8 text-slate-600">
                “Koleksi perpustakaan bukan sekadar daftar bacaan. Ia adalah peta yang membantu peneliti
                menentukan arah.”
            </p>
            <a href="<?= url('/tentang') ?>" class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-accent-700 hover:text-accent-600">
                Pelajari tujuan dan metode
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="lg:col-span-7">
            <div class="space-y-6 text-sm leading-7 text-slate-600">
                <p>
                    Pustaka DPR merupakan implementasi penelitian skripsi yang menggabungkan katalog publikasi
                    DPR RI dengan Sistem Pendukung Keputusan. Tujuannya membantu mahasiswa menemukan e-book
                    yang relevan, tanpa mengabaikan pertimbangan akademik atas kualitas dan kelengkapan materi.
                </p>
                <p>
                    Rekomendasi tidak dihasilkan dari popularitas semata. Delapan kriteria penelitian dinilai
                    oleh administrator, sementara kesesuaian minat dan relevansi bidang dihitung dari pilihan
                    subbidang mahasiswa. Seluruh parameter perhitungan disimpan agar hasil dapat ditelusuri dan
                    dibandingkan dengan perhitungan manual.
                </p>
                <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                    <p class="flex items-start gap-2.5 text-xs leading-5 text-slate-500">
                        <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"></i>
                        Metadata dan tautan publikasi bersumber dari portal e-media resmi DPR RI. Platform ini
                        bukan situs resmi DPR RI dan tidak mengklaim memiliki data pembacaan yang tidak tersedia.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-navy-900">
    <div class="container-page flex flex-col gap-8 py-12 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">Mulai sekarang</p>
            <h2 class="mt-3 font-serif text-3xl font-medium tracking-tight text-white">
                Siap menemukan referensi berikutnya?
            </h2>
            <p class="mt-3 text-sm leading-6 text-slate-300">
                Buat akun mahasiswa, atur bidang minat, dan jalankan perhitungan rekomendasi TOPSIS.
            </p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="<?= url(auth_check() && is_student() ? '/rekomendasi' : '/register') ?>"
               class="btn btn-lg bg-white text-navy-900 hover:bg-slate-100">
                <i data-lucide="sparkles" class="h-4 w-4"></i>
                Mulai Rekomendasi
            </a>
            <a href="<?= url('/jelajahi') ?>"
               class="btn btn-lg border border-white/25 text-white hover:bg-white/10">
                Jelajahi Koleksi
            </a>
        </div>
    </div>
</section>
