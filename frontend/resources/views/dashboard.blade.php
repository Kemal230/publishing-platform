@extends('layouts.app')

@section('title', 'Dashboard - Publishing Platform')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-500 mt-1">Selamat datang, {{ session('user.name') }}! Berikut ringkasan katalog Anda.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-book text-blue-600 text-2xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Buku</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_books']) }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
        <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-user-edit text-emerald-600 text-2xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Penulis</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_authors']) }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
        <div class="w-14 h-14 bg-violet-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas fa-building text-violet-600 text-2xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Penerbit</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_publishers']) }}</p>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('books.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl p-4 flex items-center gap-3 transition shadow-sm">
        <i class="fas fa-plus-circle text-xl"></i>
        <span class="font-semibold">Tambah Buku</span>
    </a>
    <a href="{{ route('authors.create') }}"
       class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl p-4 flex items-center gap-3 transition shadow-sm">
        <i class="fas fa-user-plus text-xl"></i>
        <span class="font-semibold">Tambah Penulis</span>
    </a>
    <a href="{{ route('publishers.create') }}"
       class="bg-violet-600 hover:bg-violet-700 text-white rounded-xl p-4 flex items-center gap-3 transition shadow-sm">
        <i class="fas fa-plus text-xl"></i>
        <span class="font-semibold">Tambah Penerbit</span>
    </a>
</div>

<!-- Recent Books Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-clock text-blue-500"></i> Buku Terbaru
        </h2>
        <a href="{{ route('books.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        @if(count($recentBooks))
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Penulis</th>
                    <th class="px-6 py-3">Penerbit</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Genre</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($recentBooks as $book)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $book['title'] }}</div>
                        @if($book['isbn'])
                            <div class="text-xs text-gray-400">ISBN: {{ $book['isbn'] }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $book['author']['name'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $book['publisher']['name'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-700 font-medium">Rp {{ number_format($book['price'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($book['genre'])
                            <span class="inline-flex px-2 py-1 text-xs font-medium bg-blue-50 text-blue-700 rounded-full">
                                {{ $book['genre'] }}
                            </span>
                        @else <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('books.show', $book['id']) }}"
                           class="text-blue-600 hover:text-blue-800 transition">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div class="py-12 text-center text-gray-400">
                <i class="fas fa-book-open text-4xl mb-3"></i>
                <p>Belum ada buku. <a href="{{ route('books.create') }}" class="text-blue-600 hover:underline">Tambah sekarang</a></p>
            </div>
        @endif
    </div>
</div>
@endsection
