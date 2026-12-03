@extends('layouts.auth')

@section('left-content')
<h1 class="text-4xl font-bold text-white leading-normal text-balance">
    Buat Password Baru
</h1>
<p class="text-md font-medium text-[#8B7EA1] text-balance">
    Gunakan password baru minimal 8 karakter agar akun SI-GAMER kamu tetap aman.
</p>
@endsection

@section('right-content')
<div class="flex flex-col gap-1 mb-6">
    <h1 class="text-2xl font-bold text-white text-center">Reset Password</h1>
    <p class="text-sm font-medium text-[#8B7EA1] text-center">Akun: {{ session('reset_email') }}</p>
</div>

<form action="{{ route('password.update') }}" method="POST" class="flex flex-col gap-4">
    @csrf
    <div class="flex flex-col gap-2">
        <label for="password" class="text-white font-semibold">Password Baru</label>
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

    <div class="flex flex-col gap-2">
        <label for="password-confirmation" class="text-white font-semibold">Konfirmasi Password</label>
        <div class="relative">
            <i data-lucide="lock" stroke-width="1.5" class="w-5 h-5 top-1/2 -translate-y-1/2 absolute left-4 text-[#8B7EA1]"></i>
            <input id="password-confirmation"
                   type="password"
                   name="password_confirmation"
                   placeholder="•••••••••••"
                   class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-lg pl-11 pr-4 py-4 focus:outline-none focus:border-purple-500/50 focus:ring-1 focus:ring-purple-500/50 transition-colors placeholder-[#8B7EA1]/50 text-sm"
                   required>
            <i id="eye-password-confirmation" class="top-1/2 -translate-y-1/2 ph ph-eye absolute right-4 text-[#8B7EA1] text-lg cursor-pointer"></i>
        </div>
    </div>

    @if($errors->any())
        <div class="flex items-center gap-2">
            <i class="ph text-red-500 ph-warning-circle"></i>
            <p class="text-red-500 text-sm">{{ $errors->first() }}</p>
        </div>
    @endif

    <button type="submit" class="w-full mt-4 bg-[#9333EA] text-white font-bold py-3 rounded-lg hover:bg-purple-500 transition-colors cursor-pointer">
        Simpan Password
    </button>
</form>

<p class="text-center text-sm text-[#8B7EA1] mt-6">
    Bukan email ini? <a href="{{ route('password.request') }}" class="cursor-pointer text-purple-400 font-semibold hover:text-purple-500 hover:underline transition-colors">Ganti Email</a>
</p>

<script>
    function setupToggle(eyeId, inputId) {
        const eye = document.getElementById(eyeId);
        const input = document.getElementById(inputId);

        eye.addEventListener('click', () => {
            if (input.type === 'password') {
                input.type = 'text';
                eye.classList.remove('ph-eye');
                eye.classList.add('ph-eye-slash');
            } else {
                input.type = 'password';
                eye.classList.remove('ph-eye-slash');
                eye.classList.add('ph-eye');
            }
        });
    }

    setupToggle('eye-password', 'password');
    setupToggle('eye-password-confirmation', 'password-confirmation');
</script>
@endsection
