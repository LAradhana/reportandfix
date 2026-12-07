@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')

    <h2 class="text-2xl font-bold text-slate-900">Buat Akun</h2>
    <p class="mt-1 text-sm text-slate-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-aksen hover:underline">Masuk</a>
    </p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="nama_user" class="label">Nama lengkap</label>
            <input type="text" id="nama_user" name="nama_user" value="{{ old('nama_user') }}" class="isian"
                placeholder="Nama lengkap" required autofocus autocomplete="name">
            @error('nama_user') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="label">Alamat email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="isian"
                placeholder="nama@email.com" required autocomplete="email">
            @error('email') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="label">Kata sandi</label>
            <input type="password" id="password" name="password" class="isian"
                placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password') <p class="galat">{{ $message }}</p> @enderror
        </div>

        {{-- dicek oleh aturan 'confirmed' di AuthController --}}
        <div>
            <label for="password_confirmation" class="label">Ulangi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="isian"
                placeholder="Ketik ulang kata sandi" required autocomplete="new-password">
        </div>

        <p class="bantuan">Akun baru terdaftar sebagai pelapor.</p>

        <button type="submit" class="tombol tombol-utama w-full">Daftar</button>
    </form>

@endsection
