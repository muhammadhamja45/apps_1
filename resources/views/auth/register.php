<div>
    <p class="eyebrow">Akun mahasiswa</p>
    <h1 class="display-title mt-2 text-3xl">Buat akun untuk mulai menjelajah</h1>
    <p class="mt-3 text-sm leading-6 text-slate-500">
        Lengkapi data berikut. Bidang minat akademik dapat Anda atur setelah akun dibuat.
    </p>

    <form method="post" action="<?= url('/register') ?>" class="mt-8 space-y-5" novalidate>
        <?= csrf_field() ?>

        <div>
            <label for="name" class="label">Nama lengkap</label>
            <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" required autocomplete="name"
                   maxlength="120" class="input" placeholder="Nama lengkap Anda">
        </div>

        <div>
            <label for="email" class="label">Alamat email</label>
            <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email"
                   maxlength="160" class="input" placeholder="nama@kampus.ac.id">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="label">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="new-password"
                       minlength="8" class="input" placeholder="Minimal 8 karakter">
            </div>
            <div>
                <label for="password_confirmation" class="label">Ulangi kata sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       autocomplete="new-password" minlength="8" class="input" placeholder="Ulangi kata sandi">
            </div>
        </div>

        <div class="border-t border-slate-200 pt-5">
            <p class="text-xs font-medium uppercase tracking-[0.08em] text-slate-400">Data akademik <span class="normal-case tracking-normal text-slate-400">(opsional)</span></p>

            <div class="mt-4 space-y-5">
                <div>
                    <label for="nim" class="label">NIM</label>
                    <input type="text" id="nim" name="nim" value="<?= e(old('nim')) ?>" maxlength="30"
                           class="input" placeholder="Nomor induk mahasiswa">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="study_program" class="label">Program studi</label>
                        <input type="text" id="study_program" name="study_program" value="<?= e(old('study_program')) ?>"
                               maxlength="120" class="input" placeholder="Contoh: Teknik Informatika">
                    </div>
                    <div>
                        <label for="semester" class="label">Semester</label>
                        <input type="number" id="semester" name="semester" value="<?= e(old('semester')) ?>"
                               min="1" max="20" class="input" placeholder="Contoh: 7">
                    </div>
                </div>

                <div>
                    <label for="faculty" class="label">Fakultas</label>
                    <input type="text" id="faculty" name="faculty" value="<?= e(old('faculty')) ?>"
                           maxlength="120" class="input" placeholder="Nama fakultas">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-full">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Buat akun
        </button>
    </form>

    <div class="mt-8 border-t border-slate-200 pt-6 text-sm text-slate-500">
        Sudah memiliki akun?
        <a href="<?= url('/login') ?>" class="font-medium text-accent-700 hover:text-accent-600">Masuk di sini</a>
    </div>

    <div class="mt-4 text-xs text-slate-400">
        <a href="<?= url('/') ?>" class="inline-flex items-center gap-1.5 hover:text-slate-600">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Kembali ke beranda
        </a>
    </div>
</div>
