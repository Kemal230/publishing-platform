@extends('layouts.auth')

@section('title', 'Login - Publishing Platform')

@section('content')
<h2 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang</h2>
<p class="text-gray-500 mb-6">Masuk ke akun Anda</p>

@if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('login.post') }}" method="POST" novalidate>
    @csrf
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <i class="fas fa-envelope text-gray-400 text-sm"></i>
            </div>
            <input type="email" name="email" value="{{ old('email') }}" required
                   placeholder="email@example.com"
                   class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition
                          {{ $errors->has('email') ? 'border-red-400 bg-red-50' : '' }}">
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400 text-sm"></i>
            </div>
            <input type="password" name="password" id="password" required
                   placeholder="••••••••"
                   class="w-full pl-9 pr-10 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            <button type="button" onclick="togglePassword('password', 'toggleIcon')"
                    class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                <i id="toggleIcon" class="fas fa-eye text-sm"></i>
            </button>
        </div>
    </div>

    <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200 flex items-center justify-center gap-2">
        <i class="fas fa-sign-in-alt"></i>
        Masuk
    </button>
</form>

<p class="mt-5 text-center text-sm text-gray-500">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">Daftar sekarang</a>
</p>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endsection
