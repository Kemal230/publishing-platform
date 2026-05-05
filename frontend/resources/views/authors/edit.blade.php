@extends('layouts.app')

@section('title', 'Edit Penulis')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('authors.index') }}" class="text-gray-400 hover:text-gray-600 transition">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Penulis</h1>
        <p class="text-gray-500 mt-0.5">Perbarui data: <strong>{{ $author['name'] }}</strong></p>
    </div>
</div>

@if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
        <p class="font-semibold mb-2 flex items-center gap-2"><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:</p>
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="max-w-2xl">
    <form action="{{ route('authors.update', $author['id']) }}" method="POST">
        @csrf @method('PUT')
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-800 pb-3 border-b border-gray-100">Informasi Penulis</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $author['name']) }}" required
                       class="w-full border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $author['email']) }}"
                       class="w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }} rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none transition">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="birth_date"
                           value="{{ old('birth_date', $author['birth_date'] ? \Carbon\Carbon::parse($author['birth_date'])->format('Y-m-d') : '') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kebangsaan</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $author['nationality']) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Biografi</label>
                <textarea name="bio" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none resize-none transition">{{ old('bio', $author['bio']) }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('authors.index') }}"
               class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-gray-600 px-6 py-2.5 rounded-lg transition text-sm font-medium">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
