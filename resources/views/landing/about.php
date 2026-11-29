<?php
$demoScores = setting_is_demo('demo_scores');
$fieldsCount = count($subjectsByField);
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-14 lg:py-20">
        <nav class="text-xs text-slate-400" aria-label="Breadcrumb">
            <a href="<?= url('/') ?>" class="hover:text-navy-900">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-slate-600">Tentang</span>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <p class="eyebrow">Tentang platform</p>
                <h1 class="display-title mt-3 text-4xl leading-tight sm:text-5xl">
                    Katalog publikasi dan rekomendasi akademik dalam satu tempat.
                </h1>
                <p class="mt-5 max-w-2xl text-[15px] leading-7 text-slate-600">
                    Pustaka DPR dirancang sebagai implementasi penelitian Sistem Pendukung Keputusan untuk
                    membantu mahasiswa memilih e-book DPR RI berdasarkan minat dan pertimbangan akademik.
                </p>
            </div>
            <div class="lg:col-span-4">
                <dl class="grid grid-cols-2 gap-4 border-l border-slate-300 pl-6">
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Koleksi</dt>
                        <dd class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= (int) $totalEbooks ?></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Bidang</dt>
                        <dd class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= $fieldsCount ?></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Kriteria</dt>
                        <dd class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= count($criteria) ?></dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Metode</dt>
                        <dd class="mt-1 font-serif text-2xl font-medium text-navy-900">TOPSIS</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-14 lg:py-16">
    <?php if ($demoScores): ?>
        <div class="mb-10 flex items-start gap-3 rounded-md border border-amber-200 bg-amber-50 p-4">
            <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
            <p class="text-sm leading-6 text-amber-900">
                <span class="font-semibold">Data penilaian saat ini berstatus DEMO.</span>
                Nilai kriteria dan bobot awal belum merepresentasikan penilaian akademik final. Administrator
                dapat menghapus data demo dan mengisi penilaian yang sebenarnya melalui panel administrasi.
            </p>
        </div>
    <?php endif; ?>

    <div class="grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <article class="space-y-10">
                <div>
                    <h2 class="font-serif text-2xl font-medium text-navy-900">Tujuan penelitian</h2>
                    <div class="mt-4 space-y-4 text-sm leading-7 text-slate-600">
                        <p>
                            Penelitian ini bertujuan membangun sistem pendukung keputusan yang membantu mahasiswa
                            bidang Hukum dan Ilmu Sosial Politik memilih e-book DPR RI yang sesuai dengan minat
                            akademik mereka. Sistem tidak menggantikan pertimbangan peneliti, tetapi menyediakan
                            urutan alternatif yang dapat dipertanggungjawabkan.
                        </p>
                        <p>
                            Setiap alternatif e-book dinilai terhadap delapan kriteria penelitian. Dua kriteria
                            berkaitan langsung dengan preferensi mahasiswa, sedangkan enam kriteria lainnya
                            merupakan penilaian akademik administrator terhadap isi dan akses publikasi.
                        </p>
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-2xl font-medium text-navy-900">Sumber data</h2>
                    <div class="mt-4 space-y-4 text-sm leading-7 text-slate-600">
                        <p>
                            Metadata judul, deskripsi, sampul, jumlah halaman, dan tautan dokumen berasal dari
                            portal e-media DPR RI. Data tersebut ditempatkan pada tabel staging
                            (<code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">ebook_showcase</code>)
                            sebelum disinkronkan ke katalog aplikasi.
                        </p>
                        <p>
                            Aplikasi tidak mengklaim memiliki data log keterbacaan atau popularitas resmi DPR RI.
                            Penilaian kriteria akademik diberikan oleh administrator melalui formulir penilaian
                            yang disediakan, dan setiap nilai dapat disertai catatan dasar penilaian.
                        </p>
                        <a href="https://emedia.dpr.go.id/publishing/e-book" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-sm font-medium text-accent-700 hover:text-accent-600">
                            Kunjungi portal E-Media DPR RI
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-2xl font-medium text-navy-900">Metode TOPSIS</h2>
                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        TOPSIS memilih alternatif yang memiliki jarak terdekat terhadap solusi ideal positif
                        dan jarak terjauh terhadap solusi ideal negatif. Tahapan yang diterapkan:
                    </p>
                    <ol class="mt-4 grid gap-3 text-sm leading-6 text-slate-600 sm:grid-cols-2">
                        <?php
                        $topsisSteps = [
                            'Normalisasi bobot kriteria',
                            'Penyusunan matriks keputusan',
                            'Normalisasi matriks (Euclidean)',
                            'Perhitungan matriks ternormalisasi terbobot',
                            'Penentuan solusi ideal positif dan negatif',
                            'Perhitungan jarak Euclidean',
                            'Perhitungan nilai preferensi',
                            'Perankingan alternatif',
                        ];
                        ?>
                        <?php foreach ($topsisSteps as $index => $step): ?>
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-slate-200 text-[11px] font-semibold text-slate-500"><?= $index + 1 ?></span>
                                <span><?= e($step) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <div>
                    <h2 class="font-serif text-2xl font-medium text-navy-900">Kriteria penelitian</h2>
                    <div class="mt-4 overflow-hidden rounded-md border border-slate-200">
                        <table class="table-base">
                            <thead>
                                <tr>
                                    <th class="w-16">Kode</th>
                                    <th>Kriteria</th>
                                    <th class="w-28">Jenis</th>
                                    <th class="w-32">Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($criteria as $criterion): ?>
                                    <tr>
                                        <td class="font-medium text-navy-900"><?= e($criterion['code']) ?></td>
                                        <td><?= e($criterion['name']) ?></td>
                                        <td>
                                            <span class="badge <?= $criterion['criterion_type'] === 'cost' ? 'badge-amber' : 'badge-blue' ?>">
                                                <?= e(criterion_type_label((string) $criterion['criterion_type'])) ?>
                                            </span>
                                        </td>
                                        <td class="tabular text-slate-600">
                                            <?= $criterion['weight'] !== null ? format_number($criterion['weight'], 2) : 'Belum diatur' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-2xl font-medium text-navy-900">Etika dan batasan data</h2>
                    <div class="mt-4 space-y-4 text-sm leading-7 text-slate-600">
                        <p>
                            Nilai kriteria adalah hasil penilaian akademik administrator, bukan data statistik
                            pembacaan. Karena itu, hasil rekomendasi harus dibaca sebagai alat bantu pengambilan
                            keputusan, bukan penilaian mutlak atas kualitas publikasi.
                        </p>
                        <p>
                            Aplikasi menyimpan parameter bobot, matriks keputusan, solusi ideal, jarak, dan nilai
                            preferensi untuk setiap perhitungan. Riwayat ini memungkinkan peneliti memverifikasi
                            hasil terhadap perhitungan manual.
                        </p>
                    </div>
                </div>
            </article>
        </div>

        <aside class="lg:col-span-4">
            <div class="sticky top-24 space-y-5">
                <div class="card p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Ringkasan</p>
                    <dl class="mt-4 space-y-4">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                            <dt class="text-sm text-slate-500">Jumlah e-book</dt>
                            <dd class="text-sm font-medium text-navy-900"><?= (int) $totalEbooks ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                            <dt class="text-sm text-slate-500">Bidang minat</dt>
                            <dd class="text-sm font-medium text-navy-900"><?= $fieldsCount ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                            <dt class="text-sm text-slate-500">Kriteria aktif</dt>
                            <dd class="text-sm font-medium text-navy-900"><?= count($criteria) ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-slate-500">Skala penilaian</dt>
                            <dd class="text-sm font-medium text-navy-900">
                                <?= format_number(setting('score_min', 1), 0) ?>–<?= format_number(setting('score_max', 5), 0) ?>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-lg bg-navy-900 p-5 text-white">
                    <i data-lucide="library-big" class="h-5 w-5 text-slate-300"></i>
                    <p class="mt-4 font-serif text-lg leading-7">
                        Mulai dari minat Anda, lalu bandingkan hasilnya dengan pertimbangan akademik.
                    </p>
                    <a href="<?= url('/rekomendasi') ?>" class="mt-5 inline-flex items-center gap-1.5 text-sm font-medium text-slate-200 hover:text-white">
                        Buka halaman rekomendasi
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>
        </aside>
    </div>
</section>
