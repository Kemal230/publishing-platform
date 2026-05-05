@extends('layouts.app')

@section('title', $publisher['name'] ?? 'Detail Penerbit')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('publishers.index') }}" class="text-gray-400 hover:text-gray-600 transition">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Detail Penerbit</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-xl bg-violet-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-building text-violet-600 text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $publisher['name'] }}</h2>
                    @if($publisher['established_year'])
                        <p class="text-sm text-gray-500 mt-0.5">Berdiri sejak {{ $publisher['established_year'] }}</p>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Email</p>
                    <p class="text-gray-800 mt-1">{{ $publisher['email'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Telepon</p>
                    <p class="text-gray-800 mt-1">{{ $publisher['phone'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Website</p>
                    @if($publisher['website'])
                        <a href="{{ $publisher['website'] }}" target="_blank" class="text-blue-600 hover:text-blue-700 mt-1 block text-sm">
                            {{ $publisher['website'] }}
                        </a>
                    @else <p class="text-gray-400 mt-1">-</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Total Buku</p>
                    <p class="text-gray-800 font-bold mt-1">{{ $publisher['books_count'] ?? count($publisher['books'] ?? []) }}</p>
                </div>
            </div>
            @if($publisher['address'])
                <div class="pt-4 mt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-medium mb-1">Alamat</p>
                    <p class="text-gray-700 text-sm">{{ $publisher['address'] }}</p>
                </div>
            @endif
        </div>

        <!-- Books by this publisher -->
        @if(!empty($publisher['books']))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Buku dari {{ $publisher['name'] }}</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($publisher['books'] as $book)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                    <div>
                        <a href="{{ route('books.show', $book['id']) }}"
                           class="font-medium text-gray-900 hover:text-blue-600 transition">{{ $book['title'] }}</a>
                        <div class="flex items-center gap-3 mt-1">
                            @if($book['genre'])
                                <span class="text-xs px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full">{{ $book['genre'] }}</span>
                            @endif
                            @if(isset($book['author']['name']))
                                <span class="text-xs text-gray-400">oleh {{ $book['author']['name'] }}</span>
                            @endif
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-700 flex-shrink-0 ml-4">Rp {{ number_format($book['price'], 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-3">
            <a href="{{ route('publishers.edit', $publisher['id']) }}"
               class="w-full flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-medium py-2.5 rounded-lg transition">
                <i class="fas fa-edit"></i> Edit Penerbit
            </a>
            <button onclick="confirmDelete('{{ route('publishers.destroy', $publisher['id']) }}', '{{ addslashes($publisher['name']) }}')"
                    class="w-full flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 font-medium py-2.5 rounded-lg transition border border-red-200">
                <i class="fas fa-trash"></i> Hapus Penerbit
            </button>
            <a href="{{ route('publishers.index') }}"
               class="w-full flex items-center justify-center gap-2 border border-gray-300 hover:bg-gray-50 text-gray-600 font-medium py-2.5 rounded-lg transition text-sm">
                <i class="fas fa-list"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 max-w-sm w-full mx-4">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
        </div>
        <p class="text-gray-600 text-sm mb-6">Hapus penerbit <strong id="deleteItemName"></strong>?</p>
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
