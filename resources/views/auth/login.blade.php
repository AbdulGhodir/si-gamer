@extends('layouts.auth')

@section('left-content')
<h1 class="text-4xl font-bold text-white leading-normal text-balance">
    Main Lebih Seru dengan Booking Lebih Mudah
</h1>
<p class="text-md font-medium text-[#8B7EA1] text-balance">
    Booking PlayStation & PC Gamin dengan mudah, cepat, dan aman.
</p>
@endsection

@section('right-content')
<div class="flex flex-col gap-1 mb-6">
    <h1 class="text-2xl font-bold text-white text-center">Masuk ke Akun</h1>
    <p class="text-sm font-medium text-[#8B7EA1] text-center">Selamat datang kembali, Gamer</p>
</div>

<form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-6">
    @csrf
    <div class="flex flex-col gap-2">
        <label for="email" class="text-white font-semibold">Email</label>
        <div class="relative">
            <i data-lucide="mail" stroke-width="1.5" class="w-5 h-5 top-1/2 -translate-y-1/2 absolute left-4 text-[#8B7EA1]"></i>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="gamer247@gmail.com"
                   class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-lg pl-11 pr-4 py-4 focus:outline-none focus:border-purple-500/50 focus:ring-1 focus:ring-purple-500/50 transition-colors placeholder-[#8B7EA1]/50 text-sm"
                   required>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <label for="password" class="text-white font-semibold">Password</label>
        <div class="relative">
            <i data-lucide="lock" stroke-width="1.5" class="w-5 h-5 top-1/2 -translate-y-1/2 absolute left-4 text-[#8B7EA1]"></i>
            <input id="password"
                   type="password"
                   name="password"
                   placeholder="•••••••••••"
                   class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-lg pl-11 pr-4 py-4 focus:outline-none focus:border-purple-500/50 focus:ring-1 focus:ring-purple-500/50 transition-colors placeholder-[#8B7EA1]/50 text-sm"
                   required>
            <i id="eye-password" class="top-1/2 -translate-y-1/2 ph ph-eye absolute right-4 text-[#8B7EA1] text-lg cursor-pointer"></i>
        </div>
    </div>

    <div class="flex justify-between items-center">
        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember" class="cursor-pointer w-3 h-3 rounded text-purple-500">
            <label for="remember" class="text-sm font-medium text-[#8B7EA1]">Ingat Saya</label>
        </div>
        <a href="{{ route('password.request') }}" class="text-sm font-medium text-purple-500 hover:underline">Lupa Password?</a>
    </div>

    @if($errors->any())
    <div class="flex items-center gap-2">
        <i class="ph text-red-500 ph-warning-circle"></i>
        <p class="text-red-500 text-sm">{{ $errors->first() }}</p>
    </div>
    @endif

    <button type="submit" class="w-full mt-6 bg-[#9333EA] text-white font-bold py-3 rounded-lg hover:bg-purple-500 transition-colors cursor-pointer">Masuk</button>
</form>

<div class="flex flex-col gap-6">
    <p class="text-center text-sm text-[#8B7EA1]">
        Belum punya akun? <a href="/register" class="cursor-pointer text-purple-400 font-semibold hover:text-purple-500 hover:underline transition-colors">Daftar sekarang</a>
    </p>
</div>

<script>
    const eyePassword = document.getElementById('eye-password');
    const password = document.getElementById('password');

    eyePassword.addEventListener('click', () => {
        if (password.type === 'password') {
            password.type = 'text';
            eyePassword.classList.remove('ph-eye');
            eyePassword.classList.add('ph-eye-slash');
        } else {
            password.type = 'password';
            eyePassword.classList.remove('ph-eye-slash');
            eyePassword.classList.add('ph-eye');
        }
    });
</script>
@endsection