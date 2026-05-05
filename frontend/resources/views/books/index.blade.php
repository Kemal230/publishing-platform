@extends('layouts.app')

@section('title', 'Manajemen Buku')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Buku</h1>
        <p class="text-gray-500 mt-0.5">Kelola semua buku dalam katalog</p>
    </div>
    <a href="{{ route('books.create') }}"
       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium transition shadow-sm">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('books.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-44">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Judul, ISBN..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-600 mb-1">Penulis</label>
            <select name="author_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Penulis</option>
                @foreach($authors as $author)
                    <option value="{{ $author['id'] }}" {{ ($filters['author_id'] ?? '') == $author['id'] ? 'selected' : '' }}>
                        {{ $author['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-600 mb-1">Penerbit</label>
            <select name="publisher_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Penerbit</option>
                @foreach($publishers as $publisher)
                    <option value="{{ $publisher['id'] }}" {{ ($filters['publisher_id'] ?? '') == $publisher['id'] ? 'selected' : '' }}>
                        {{ $publisher['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <label class="block text-xs font-medium text-gray-600 mb-1">Urutkan</label>
            <select name="sort_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="created_at" {{ ($filters['sort_by'] ?? '') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                <option value="title" {{ ($filters['sort_by'] ?? '') == 'title' ? 'selected' : '' }}>Judul</option>
                <option value="price" {{ ($filters['sort_by'] ?? '') == 'price' ? 'selected' : '' }}>Harga</option>
                <option value="published_date" {{ ($filters['sort_by'] ?? '') == 'published_date' ? 'selected' : '' }}>Tgl Terbit</option>
            </select>
        </div>
        <div class="w-28">
            <label class="block text-xs font-medium text-gray-600 mb-1">Arah</label>
            <select name="sort_dir" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="desc" {{ ($filters['sort_dir'] ?? 'desc') == 'desc' ? 'selected' : '' }}>Desc</option>
                <option value="asc"  {{ ($filters['sort_dir'] ?? '') == 'asc' ? 'selected' : '' }}>Asc</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="fas fa-search"></i> Filter
            </button>
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center gap-1.5 border border-gray-300 hover:bg-gray-50 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    @if(count($books))
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Penulis</th>
                    <th class="px-6 py-3">Penerbit</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Stok</th>
                    <th class="px-6 py-3">Genre</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($books as $book)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $book['id'] }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900 max-w-xs truncate">{{ $book['title'] }}</div>
                        @if($book['isbn'])
                            <div class="text-xs text-gray-400 mt-0.5">{{ $book['isbn'] }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $book['author']['name'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $book['publisher']['name'] ?? '-' }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">Rp {{ number_format($book['price'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                     {{ $book['stock'] > 10 ? 'bg-green-50 text-green-700' : ($book['stock'] > 0 ? 'bg-yellow-50 text-yellow-700' : 'bg-red-50 text-red-700') }}">
                            {{ $book['stock'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($book['genre'])
                            <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs rounded-full">{{ $book['genre'] }}</span>
                        @else <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('books.show', $book['id']) }}"
                               class="p-1.5 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition" title="Detail">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('books.edit', $book['id']) }}"
                               class="p-1.5 rounded-lg text-gray-500 hover:text-amber-600 hover:bg-amber-50 transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <button onclick="confirmDelete('{{ route('books.destroy', $book['id']) }}', '{{ addslashes($book['title']) }}')"
                                    class="p-1.5 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-gray-100">
        @include('components.pagination', ['meta' => $meta, 'currentUrl' => route('books.index')])
    </div>
    @else
        <div class="py-16 text-center text-gray-400">
            <i class="fas fa-book-open text-5xl mb-4"></i>
            <p class="text-lg font-medium text-gray-500">Belum ada buku</p>
            <p class="text-sm mt-1 mb-4">Mulai tambahkan buku ke katalog Anda</p>
            <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                <i class="fas fa-plus"></i> Tambah Buku
            </a>
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 max-w-sm w-full mx-4">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
        </div>
        <p class="text-gray-600 text-sm mb-6">Apakah Anda yakin ingin menghapus buku <strong id="deleteItemName"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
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
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endpush
