@extends('layouts.app')

@section('title', 'Tambah Penerbit')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('publishers.index') }}" class="text-gray-400 hover:text-gray-600 transition">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Penerbit</h1>
        <p class="text-gray-500 mt-0.5">Isi data penerbit baru</p>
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
    <form action="{{ route('publishers.store') }}" method="POST">
        @csrf
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-800 pb-3 border-b border-gray-100">Informasi Penerbit</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerbit <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama penerbit"
                       class="w-full border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 outline-none transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="info@penerbit.com"
                           class="w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }} rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 outline-none transition">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="021-xxxxxxxx"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                    <input type="url" name="website" value="{{ old('website') }}" placeholder="https://www.penerbit.com"
                           class="w-full border {{ $errors->has('website') ? 'border-red-400' : 'border-gray-300' }} rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 outline-none transition">
                    @error('website') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Berdiri</label>
                    <input type="number" name="established_year" value="{{ old('established_year') }}"
                           min="1800" max="{{ date('Y') }}" placeholder="{{ date('Y') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="3" placeholder="Alamat lengkap penerbit..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 outline-none resize-none transition">{{ old('address') }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-violet-600 hover:bg-violet-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                <i class="fas fa-save"></i> Simpan Penerbit
            </button>
            <a href="{{ route('publishers.index') }}"
               class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-gray-600 px-6 py-2.5 rounded-lg transition text-sm font-medium">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
