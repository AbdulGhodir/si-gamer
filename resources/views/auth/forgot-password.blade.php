@extends('layouts.auth')

@section('left-content')
<h1 class="text-4xl font-bold text-white leading-normal text-balance">
    Lupa Password Akunmu?
</h1>
<p class="text-md font-medium text-[#8B7EA1] text-balance">
    Masukkan email akun yang terdaftar untuk membuat password baru dan kembali bermain di SI-GAMER.
</p>
@endsection

@section('right-content')
<div class="flex flex-col gap-1 mb-6">
    <h1 class="text-2xl font-bold text-white text-center">Lupa Password</h1>
    <p class="text-sm font-medium text-[#8B7EA1] text-center">Masukkan email yang terdaftar</p>
</div>

<form action="{{ route('password.check_email') }}" method="POST" class="flex flex-col gap-6">
    @csrf
    <div class="flex flex-col gap-2">
        <label for="email" class="text-white font-semibold">Email</label>
        <div class="relative">
            <i data-lucide="mail" stroke-width="1.5" class="w-5 h-5 top-1/2 -translate-y-1/2 absolute left-4 text-[#8B7EA1]"></i>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="gamer247@gmail.com"
                   class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-lg pl-11 pr-4 py-4 focus:outline-none focus:border-purple-500/50 focus:ring-1 focus:ring-purple-500/50 transition-colors placeholder-[#8B7EA1]/50 text-sm"
                   required>
        </div>
    </div>

    @if($errors->any())
        <div class="flex items-center gap-2">
            <i class="ph text-red-500 ph-warning-circle"></i>
            <p class="text-red-500 text-sm">{{ $errors->first() }}</p>
        </div>
    @endif

    <button type="submit" class="w-full mt-2 bg-[#9333EA] text-white font-bold py-3 rounded-lg hover:bg-purple-500 transition-colors cursor-pointer">
        Lanjut
    </button>
</form>

<p class="text-center text-sm text-[#8B7EA1] mt-6">
    Ingat passwordmu? <a href="{{ route('login') }}" class="cursor-pointer text-purple-400 font-semibold hover:text-purple-500 hover:underline transition-colors">Kembali ke Login</a>
</p>
@endsection
