@if(isset($meta) && $meta['last_page'] > 1)
<div class="flex items-center justify-between px-4 py-3 sm:px-6">
    <div class="text-sm text-gray-500">
        Menampilkan <span class="font-medium">{{ $meta['from'] ?? 0 }}</span>
        –<span class="font-medium">{{ $meta['to'] ?? 0 }}</span>
        dari <span class="font-medium">{{ $meta['total'] }}</span> data
    </div>
    <div class="flex items-center gap-1">
        {{-- Previous --}}
        @if($meta['current_page'] > 1)
            <a href="{{ $currentUrl }}?{{ http_build_query(array_merge(request()->query(), ['page' => $meta['current_page'] - 1])) }}"
               class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                <i class="fas fa-chevron-left"></i>
            </a>
        @else
            <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-sm text-gray-300 cursor-not-allowed">
                <i class="fas fa-chevron-left"></i>
            </span>
        @endif

        {{-- Page numbers --}}
        @php
            $start = max(1, $meta['current_page'] - 2);
            $end   = min($meta['last_page'], $meta['current_page'] + 2);
        @endphp

        @if($start > 1)
            <a href="{{ $currentUrl }}?{{ http_build_query(array_merge(request()->query(), ['page' => 1])) }}"
               class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">1</a>
            @if($start > 2) <span class="px-2 text-gray-400">…</span> @endif
        @endif

        @for($i = $start; $i <= $end; $i++)
            @if($i == $meta['current_page'])
                <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-sm font-medium">{{ $i }}</span>
            @else
                <a href="{{ $currentUrl }}?{{ http_build_query(array_merge(request()->query(), ['page' => $i])) }}"
                   class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">{{ $i }}</a>
            @endif
        @endfor

        @if($end < $meta['last_page'])
            @if($end < $meta['last_page'] - 1) <span class="px-2 text-gray-400">…</span> @endif
            <a href="{{ $currentUrl }}?{{ http_build_query(array_merge(request()->query(), ['page' => $meta['last_page']])) }}"
               class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">{{ $meta['last_page'] }}</a>
        @endif

        {{-- Next --}}
        @if($meta['current_page'] < $meta['last_page'])
            <a href="{{ $currentUrl }}?{{ http_build_query(array_merge(request()->query(), ['page' => $meta['current_page'] + 1])) }}"
               class="px-3 py-1.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                <i class="fas fa-chevron-right"></i>
            </a>
        @else
            <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-sm text-gray-300 cursor-not-allowed">
                <i class="fas fa-chevron-right"></i>
            </span>
        @endif
    </div>
</div>
@endif
