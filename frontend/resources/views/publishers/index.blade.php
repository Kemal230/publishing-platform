@extends('layouts.app')

@section('title', 'Manajemen Penerbit')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Penerbit</h1>
        <p class="text-gray-500 mt-0.5">Kelola semua penerbit dalam sistem</p>
    </div>
    <a href="{{ route('publishers.create') }}"
       class="inline-flex items-center gap-2 bg-violet-600 hover:bg-violet-700 text-white px-4 py-2.5 rounded-lg font-medium transition shadow-sm">
        <i class="fas fa-plus"></i> Tambah Penerbit
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('publishers.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-44">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama, email, alamat..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-violet-500 outline-none">
        </div>
        <div class="w-36">
            <label class="block text-xs font-medium text-gray-600 mb-1">Tahun Berdiri</label>
            <input type="number" name="established_year" value="{{ $filters['established_year'] ?? '' }}"
                   placeholder="2000" min="1800" max="{{ date('Y') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-violet-500 outline-none">
        </div>
        <div class="w-36">
            <label class="block text-xs font-medium text-gray-600 mb-1">Urutkan</label>
            <select name="sort_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-violet-500 outline-none">
                <option value="created_at"      {{ ($filters['sort_by'] ?? '') == 'created_at'      ? 'selected' : '' }}>Terbaru</option>
                <option value="name"            {{ ($filters['sort_by'] ?? '') == 'name'            ? 'selected' : '' }}>Nama</option>
                <option value="established_year"{{ ($filters['sort_by'] ?? '') == 'established_year'? 'selected' : '' }}>Tahun Berdiri</option>
            </select>
        </div>
        <div class="w-28">
            <label class="block text-xs font-medium text-gray-600 mb-1">Arah</label>
            <select name="sort_dir" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-violet-500 outline-none">
                <option value="desc" {{ ($filters['sort_dir'] ?? 'desc') == 'desc' ? 'selected' : '' }}>Desc</option>
                <option value="asc"  {{ ($filters['sort_dir'] ?? '') == 'asc'  ? 'selected' : '' }}>Asc</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center gap-1.5 bg-violet-600 hover:bg-violet-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="fas fa-search"></i> Filter
            </button>
            <a href="{{ route('publishers.index') }}" class="inline-flex items-center gap-1.5 border border-gray-300 hover:bg-gray-50 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    @if(count($publishers))
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-3">#</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Telepon</th>
                    <th class="px-6 py-3">Website</th>
                    <th class="px-6 py-3 text-center">Tahun Berdiri</th>
                    <th class="px-6 py-3 text-center">Jumlah Buku</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($publishers as $publisher)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $publisher['id'] }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-violet-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-building text-violet-600 text-xs"></i>
                            </div>
                            <span class="font-medium text-gray-900">{{ $publisher['name'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $publisher['email'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $publisher['phone'] ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($publisher['website'])
                            <a href="{{ $publisher['website'] }}" target="_blank"
                               class="text-blue-500 hover:text-blue-700 text-xs truncate max-w-32 block">
                                {{ parse_url($publisher['website'], PHP_URL_HOST) }}
                            </a>
                        @else <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center text-gray-600">{{ $publisher['established_year'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-7 h-7 bg-blue-50 text-blue-700 text-xs font-bold rounded-full">
                            {{ $publisher['books_count'] ?? 0 }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('publishers.show', $publisher['id']) }}"
                               class="p-1.5 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition" title="Detail">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('publishers.edit', $publisher['id']) }}"
                               class="p-1.5 rounded-lg text-gray-500 hover:text-amber-600 hover:bg-amber-50 transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <button onclick="confirmDelete('{{ route('publishers.destroy', $publisher['id']) }}', '{{ addslashes($publisher['name']) }}')"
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
        @include('components.pagination', ['meta' => $meta, 'currentUrl' => route('publishers.index')])
    </div>
    @else
        <div class="py-16 text-center text-gray-400">
            <i class="fas fa-building text-5xl mb-4"></i>
            <p class="text-lg font-medium text-gray-500">Belum ada penerbit</p>
            <a href="{{ route('publishers.create') }}" class="inline-flex items-center gap-2 mt-4 bg-violet-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-violet-700 transition">
                <i class="fas fa-plus"></i> Tambah Penerbit
            </a>
        </div>
    @endif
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
        <p class="text-gray-600 text-sm mb-6">Hapus penerbit <strong id="deleteItemName"></strong>? Pastikan tidak ada buku aktif.</p>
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
document.getElementById('deleteModal').addEventListener('click', function(e) { if (e.target === this) closeModal(); });
</script>
@endpush
