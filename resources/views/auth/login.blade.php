<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - Report &amp; Fix</title>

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

                    <div class="stat">
                        <strong>31 Prov</strong>
                        <span>Cakupan Wilayah</span>
                    </div>

                    <div class="stat">
                        <strong>72%</strong>
                        <span>Laporan Ditindaklanjuti</span>
                    </div> -->

                </div>

            </div>

        </div>


        <!-- =========================
             RIGHT SIDE
        ========================== -->
        <div class="auth-right">

            <div class="auth-card">

                <div class="auth-header">

                    <h2>Masuk ke Akun</h2>


                </div>


                <!-- EMAIL -->
                <form class="login-form" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">

                        <label for="email">
                            Alamat Email
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">✉</span>

                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>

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

                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>

                        </div>

                        @error('password')
                            <p>{{$message}}</p>
                        @enderror

                    </div>


                    <!-- LOGIN -->

                    <button type="submit" class="btn-login">
                        Masuk
                    </button>
                </form>





            </div>

        </div>

    </div>

</body>

</html>
