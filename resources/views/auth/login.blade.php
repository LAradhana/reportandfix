@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')

    <h2 class="text-2xl font-bold text-slate-900">Masuk ke Akun</h2>
    <p class="mt-1 text-sm text-slate-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-aksen hover:underline">Daftar</a>
    </p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="label">Alamat email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="isian"
                placeholder="nama@email.com" required autofocus autocomplete="email">
            @error('email') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="label">Kata sandi</label>
            <input type="password" id="password" name="password" class="isian"
                placeholder="Masukkan kata sandi" required autocomplete="current-password">
            @error('password') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="tombol tombol-utama w-full">Masuk</button>
    </form>

@endsection
