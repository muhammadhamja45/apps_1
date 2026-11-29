<div>
    <p class="eyebrow">Selamat datang kembali</p>
    <h1 class="display-title mt-2 text-3xl">Masuk ke akun Anda</h1>
    <p class="mt-3 text-sm leading-6 text-slate-500">
        Gunakan email dan kata sandi yang terdaftar. Formulir ini digunakan oleh mahasiswa maupun administrator.
    </p>

    <form method="post" action="<?= url('/login') ?>" class="mt-8 space-y-5" novalidate>
        <?= csrf_field() ?>

        <div>
            <label for="email" class="label">Alamat email</label>
            <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email"
                   class="input" placeholder="nama@kampus.ac.id">
        </div>

        <div>
            <label for="password" class="label">Kata sandi</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                   class="input" placeholder="Masukkan kata sandi">
        </div>

        <button type="submit" class="btn btn-primary w-full">
            <i data-lucide="log-in" class="h-4 w-4"></i>
            Masuk
        </button>
    </form>

    <div class="mt-8 border-t border-slate-200 pt-6 text-sm text-slate-500">
        Belum memiliki akun?
        <a href="<?= url('/register') ?>" class="font-medium text-accent-700 hover:text-accent-600">Daftar sebagai mahasiswa</a>
    </div>

    <div class="mt-4 text-xs text-slate-400">
        <a href="<?= url('/') ?>" class="inline-flex items-center gap-1.5 hover:text-slate-600">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Kembali ke beranda
        </a>
    </div>
</div>
