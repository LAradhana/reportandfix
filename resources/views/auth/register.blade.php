<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - Report &amp; Fix</title>

    {{-- Memakai CSS yang sama dengan halaman login --}}
    @vite('resources/css/auth/login.css')
</head>

<body>

    <div class="auth-page">

        <!-- =========================
             LEFT SIDE
        ========================== -->
        <div class="auth-left">

            <div class="overlay"></div>

            <div class="left-content">

                <div class="brand">
                    <div class="brand-icon">⚡</div>
                    <span>REPORT<span>&amp;FIX</span></span>
                </div>

                <div class="hero-content">

                    <p class="eyebrow">
                        HELPDESK FASILITAS KAMPUS
                    </p>

                    <h1>
                        Laporkan Kerusakan<br>
                        Fasilitas Kampus
                    </h1>

                    <p class="hero-description">
                        AC mati, proyektor rusak, atau kursi patah? Laporkan di sini,
                        lalu pantau perbaikannya sampai selesai.
                    </p>

                </div>

            </div>

        </div>


        <!-- =========================
             RIGHT SIDE
        ========================== -->
        <div class="auth-right">

            <div class="auth-card">

                <div class="auth-header">

                    <h2>Buat Akun</h2>
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

                </div>


                <form class="login-form" method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- NAMA -->
                    <div class="form-group">

                        <label for="nama_user">
                            Nama Lengkap
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">👤</span>

                            <input type="text" id="nama_user" name="nama_user" value="{{ old('nama_user') }}" placeholder="Nama lengkap" required autofocus>

                        </div>

                        @error('nama_user')
                            <p>{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">
                            Alamat Email
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">✉</span>

                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

                        </div>

                        @error('email')
                            <p>{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            Kata Sandi
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">🔒</span>

                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>

                        </div>

                        @error('password')
                            <p>{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- ULANGI PASSWORD (dicek oleh aturan 'confirmed') -->
                    <div class="form-group">

                        <label for="password_confirmation">
                            Ulangi Kata Sandi
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">🔒</span>

                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi" required>

                        </div>

                    </div>


                    <button type="submit" class="btn-login">
                        Daftar
                    </button>
                </form>

            </div>

        </div>

    </div>

</body>

</html>
