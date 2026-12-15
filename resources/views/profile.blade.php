@extends('layouts.spendwise')

@section('title', 'Profil')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Profil saya</h1>
            <p>Kelola informasi pribadi dan keamanan akunmu.</p>
        </div>
    </header>
    <div class="profile-layout">
        <aside class="panel profile-summary" aria-labelledby="account-summary-title">
            <header class="profile-summary-heading">
                <span class="metric-icon metric-icon--budget"><x-icon name="user" /></span>
                <h2 id="account-summary-title">Ringkasan akun</h2>
            </header>
            <dl>
                <div><dt>Nama akun</dt><dd>Raka Aditya</dd></div>
                <div><dt>Email terdaftar</dt><dd>mahasiswa@kampus.ac.id</dd></div>
                <div><dt>Status akun</dt><dd><span class="profile-status">Demo</span></dd></div>
            </dl>
            <a class="button profile-signout" href="{{ route('login') }}"><x-icon name="logout" /> Keluar dari akun</a>
        </aside>
        <div class="profile-column">
            <section class="profile-panel" aria-labelledby="personal-info-title">
                <header class="panel-heading">
                    <div>
                        <h2 id="personal-info-title">Informasi pribadi</h2>
                        <p>Informasi ini membantu menjaga akunmu tetap personal.</p>
                    </div>
                </header>
                <div class="profile-identity">
                    <div class="profile-avatar" aria-label="Inisial Raka Aditya" data-profile-avatar>RA</div>
                    <div>
                        <h2>Raka Aditya</h2>
                        <p>Anggota SpendWise</p>
                    </div>
                </div>
                <form data-profile-form>
                    <div class="profile-fields">
                        <div class="field">
                            <label for="profile-name">Nama lengkap</label>
                            <input id="profile-name" name="name" type="text" value="Raka Aditya" autocomplete="name" required>
                        </div>
                        <div class="field">
                            <label for="profile-email">Alamat email</label>
                            <input id="profile-email" name="email" type="email" value="mahasiswa@kampus.ac.id" autocomplete="email" required>
                        </div>
                    </div>
                    <div class="profile-photo-field">
                        <label class="button" for="profile-photo">Pilih foto</label>
                        <input id="profile-photo" name="photo" type="file" accept="image/*" data-profile-photo>
                        <p>JPG, PNG, atau GIF · Maks. 5 MB</p>
                    </div>
                    <p class="form-note">Perubahan hanya pratinjau dan tidak disimpan di versi contoh.</p>
                    <div class="profile-actions">
                        <button class="button primary-button" type="submit">Simpan perubahan</button>
                    </div>
                </form>
            </section>
            <section class="profile-panel" aria-labelledby="password-title">
                <header class="panel-heading">
                    <div>
                        <h2 id="password-title">Ubah kata sandi</h2>
                        <p>Gunakan kata sandi yang kuat dan tidak mudah ditebak.</p>
                    </div>
                </header>
                <p class="profile-security-note">Jangan gunakan kata sandi yang sama dengan akun lain.</p>
                <form class="profile-fields" data-password-form>
                    <div class="field">
                        <label for="current-password">Kata sandi saat ini</label>
                        <input id="current-password" name="current_password" type="password" autocomplete="current-password" required>
                    </div>
                    <div class="field">
                        <label for="new-password">Kata sandi baru</label>
                        <input id="new-password" name="new_password" type="password" minlength="8" autocomplete="new-password" required>
                    </div>
                    <div class="field">
                        <label for="confirm-password">Konfirmasi kata sandi baru</label>
                        <input id="confirm-password" name="new_password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                    </div>
                    <p class="form-note">Minimal 8 karakter. Kata sandi tidak diubah di versi contoh.</p>
                    <div class="profile-actions">
                        <button class="button primary-button" type="submit">Perbarui kata sandi</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
