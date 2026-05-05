@extends('layouts.app')

@section('title', $book['title'] ?? 'Detail Buku')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-gray-600 transition">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Detail Buku</h1>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $book['title'] }}</h2>
                    @if($book['isbn'])
                        <p class="text-sm text-gray-400 mt-1">ISBN: {{ $book['isbn'] }}</p>
                    @endif
                </div>
                @if($book['genre'])
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-sm font-medium rounded-full flex-shrink-0">
                        {{ $book['genre'] }}
                    </span>
                @endif
            </div>

            @if($book['description'])
                <p class="text-gray-600 leading-relaxed mb-4">{{ $book['description'] }}</p>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Penulis</p>
                    <a href="{{ route('authors.show', $book['author']['id'] ?? 0) }}"
                       class="text-blue-600 hover:text-blue-700 font-medium mt-1 block">
                        {{ $book['author']['name'] ?? '-' }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Penerbit</p>
                    <a href="{{ route('publishers.show', $book['publisher']['id'] ?? 0) }}"
                       class="text-blue-600 hover:text-blue-700 font-medium mt-1 block">
                        {{ $book['publisher']['name'] ?? '-' }}
                    </a>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Bahasa</p>
                    <p class="font-medium text-gray-800 mt-1">{{ $book['language'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Halaman</p>
                    <p class="font-medium text-gray-800 mt-1">{{ $book['pages'] ? number_format($book['pages']) . ' hal.' : '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Tanggal Terbit</p>
                    <p class="font-medium text-gray-800 mt-1">
                        {{ $book['published_date'] ? \Carbon\Carbon::parse($book['published_date'])->format('d M Y') : '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Ditambahkan</p>
                    <p class="font-medium text-gray-800 mt-1">
                        {{ \Carbon\Carbon::parse($book['created_at'])->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Price & Stock -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Harga & Stok</h3>
            <div class="text-3xl font-bold text-gray-900 mb-1">
                Rp {{ number_format($book['price'], 0, ',', '.') }}
            </div>
            <div class="flex items-center gap-2 mt-3">
                <span class="text-sm text-gray-500">Stok:</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-semibold
                             {{ $book['stock'] > 10 ? 'bg-green-100 text-green-700' : ($book['stock'] > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                    {{ $book['stock'] }} unit
                </span>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-3">
            <a href="{{ route('books.edit', $book['id']) }}"
               class="w-full flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-medium py-2.5 rounded-lg transition">
                <i class="fas fa-edit"></i> Edit Buku
            </a>
            <button onclick="confirmDelete('{{ route('books.destroy', $book['id']) }}', '{{ addslashes($book['title']) }}')"
                    class="w-full flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 font-medium py-2.5 rounded-lg transition border border-red-200">
                <i class="fas fa-trash"></i> Hapus Buku
            </button>
            <a href="{{ route('books.index') }}"
               class="w-full flex items-center justify-center gap-2 border border-gray-300 hover:bg-gray-50 text-gray-600 font-medium py-2.5 rounded-lg transition text-sm">
                <i class="fas fa-list"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 max-w-sm w-full mx-4">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
        </div>
        <p class="text-gray-600 text-sm mb-6">Apakah Anda yakin ingin menghapus buku <strong id="deleteItemName"></strong>?</p>
        <div class="flex gap-3 justify-end">
            <button onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">Batal</button>
            <form id="deleteForm" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(url, name) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}
function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}
</script>
@endpush
