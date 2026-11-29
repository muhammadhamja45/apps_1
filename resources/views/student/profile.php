<?php
$selectedIds = array_map('intval', $interestIds);
$currentField = old('interest_field', $profile['interest_field'] ?? array_key_first($subjectsByField));
if (!in_array($currentField, $fields, true) && $fields !== []) {
    $currentField = $fields[0];
}
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-12">
        <p class="eyebrow">Akun mahasiswa</p>
        <h1 class="display-title mt-2 text-3xl sm:text-4xl">Profil & Minat</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
            Kelola data akademik dan tentukan subbidang yang menjadi fokus rekomendasi Anda.
        </p>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="card">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-serif text-xl font-medium text-navy-900">Data profil</h2>
                    <p class="mt-1 text-xs text-slate-500">Perubahan data akan digunakan pada dashboard dan rekomendasi.</p>
                </div>

                <form method="post" action="<?= url('/profil') ?>" class="space-y-5 p-5" novalidate>
                    <?= csrf_field() ?>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="name" class="label">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="<?= e(old('name', $user['name'])) ?>"
                                   required maxlength="120" class="input">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="email" class="label">Alamat email</label>
                            <input type="email" id="email" name="email" value="<?= e(old('email', $user['email'])) ?>"
                                   required maxlength="160" class="input">
                        </div>

                        <div>
                            <label for="nim" class="label">NIM</label>
                            <input type="text" id="nim" name="nim" value="<?= e(old('nim', $profile['nim'] ?? '')) ?>"
                                   maxlength="30" class="input" placeholder="Nomor induk mahasiswa">
                        </div>

                        <div>
                            <label for="semester" class="label">Semester</label>
                            <input type="number" id="semester" name="semester" value="<?= e(old('semester', $profile['semester'] ?? '')) ?>"
                                   min="1" max="20" class="input" placeholder="Contoh: 7">
                        </div>

                        <div>
                            <label for="study_program" class="label">Program studi</label>
                            <input type="text" id="study_program" name="study_program"
                                   value="<?= e(old('study_program', $profile['study_program'] ?? '')) ?>"
                                   maxlength="120" class="input" placeholder="Contoh: Teknik Informatika">
                        </div>

                        <div>
                            <label for="faculty" class="label">Fakultas</label>
                            <input type="text" id="faculty" name="faculty"
                                   value="<?= e(old('faculty', $profile['faculty'] ?? '')) ?>"
                                   maxlength="120" class="input" placeholder="Nama fakultas">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="bio" class="label">Catatan singkat</label>
                            <textarea id="bio" name="bio" rows="3" maxlength="1000" class="textarea"
                                      placeholder="Minat penelitian, topik skripsi, atau keterangan lain (opsional)"><?= e(old('bio', $profile['bio'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-100 pt-5">
                        <p class="text-[11px] text-slate-400">Terdaftar sejak <?= e(format_date_id($user['created_at'] ?? null)) ?></p>
                        <button type="submit" class="btn btn-primary">
                            <i data-lucide="save" class="h-4 w-4"></i>
                            Simpan profil
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-5 card">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-serif text-xl font-medium text-navy-900">Keamanan akun</h2>
                    <p class="mt-1 text-xs text-slate-500">Gunakan kata sandi yang kuat dan tidak dipakai di layanan lain.</p>
                </div>

                <form method="post" action="<?= url('/profil/password') ?>" class="space-y-5 p-5" novalidate>
                    <?= csrf_field() ?>

                    <div>
                        <label for="current_password" class="label">Kata sandi saat ini</label>
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="input">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">Kata sandi baru</label>
                            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                                   class="input" placeholder="Minimal 8 karakter">
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Ulangi kata sandi baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                                   autocomplete="new-password" class="input">
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-100 pt-5">
                        <p class="text-[11px] text-slate-400">Anda akan tetap masuk setelah kata sandi diubah.</p>
                        <button type="submit" class="btn btn-secondary">
                            <i data-lucide="key-round" class="h-4 w-4"></i>
                            Ubah kata sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="card">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-serif text-xl font-medium text-navy-900">Bidang minat akademik</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Pilih satu bidang, lalu tentukan subbidang yang relevan. Minat ini memengaruhi kriteria
                        kesesuaian minat dan relevansi bidang pada TOPSIS.
                    </p>
                </div>

                <form method="post" action="<?= url('/profil/minat') ?>" class="space-y-5 p-5" novalidate>
                    <?= csrf_field() ?>

                    <div>
                        <label for="interest_field" class="label">Bidang minat</label>
                        <select id="interest_field" name="interest_field" class="select" data-field-select>
                            <?php foreach ($fields as $field): ?>
                                <option value="<?= e($field) ?>" <?= $currentField === $field ? 'selected' : '' ?>><?= e($field) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <span class="label !mb-0">Subbidang</span>
                            <span class="text-[11px] text-slate-400"><span data-selected-count>0</span> dipilih</span>
                        </div>

                        <div class="mt-2 space-y-4">
                            <?php foreach ($subjectsByField as $field => $subjects): ?>
                                <div data-subject-group="<?= e($field) ?>" class="rounded-md border border-slate-200 p-3">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400"><?= e($field) ?></p>
                                    <div class="mt-2 space-y-2">
                                        <?php foreach ($subjects as $subject): ?>
                                            <label class="flex cursor-pointer items-start gap-2.5 rounded px-1 py-1 hover:bg-slate-50">
                                                <input type="checkbox" name="subjects[]" value="<?= (int) $subject['id'] ?>"
                                                       class="form-check mt-0.5" data-subject-checkbox
                                                       <?= in_array((int) $subject['id'], $selectedIds, true) ? 'checked' : '' ?>>
                                                <span class="flex-1 text-sm text-slate-600">
                                                    <?= e($subject['name']) ?>
                                                    <span class="block text-[11px] text-slate-400"><?= (int) $subject['ebook_count'] ?> e-book</span>
                                                </span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="rounded-md bg-slate-50 p-3 text-[11px] leading-5 text-slate-500">
                        <p class="flex items-start gap-2">
                            <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                            Mengganti bidang akan mengosongkan pilihan subbidang dari bidang sebelumnya setelah disimpan.
                        </p>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        <i data-lucide="compass" class="h-4 w-4"></i>
                        Simpan bidang minat
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
