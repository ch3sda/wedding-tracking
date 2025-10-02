<div class="overflow-x-auto rounded-md border border-gray-200 bg-white shadow">
<table class="min-w-full border-collapse">
    <thead class="bg-blue-500 text-white">
        <tr>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2">Attended</th>
            <th class="px-4 py-2">Money (USD)</th>
            <th class="px-4 py-2">Money (KHR)</th>
            <th class="px-4 py-2">Note</th>
            @if(!empty($showActions) && $showActions)
                <th class="px-4 py-2">Actions</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($guests as $guest)
            <tr class="border-b hover:bg-gray-100">
                <td class="px-4 py-2">{{ $guest->name }}</td>
                <td class="px-4 py-2 text-center">{{ $guest->attended ? '✅' : '❌' }}</td>
                <td class="px-4 py-2 text-right">${{ number_format($guest->money_usd,2) }}</td>
                <td class="px-4 py-2 text-right">{{ number_format($guest->money_khr) }} ៛</td>
                <td class="px-4 py-2">{{ $guest->note }}</td>
                @if(!empty($showActions) && $showActions)
                    <td class="px-4 py-2">
                        <a href="{{ route('guests.edit', $guest->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg">
                            ✏️ Edit
                        </a>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ !empty($showActions) && $showActions ? 6 : 5 }}" class="text-center py-4 text-gray-500">No guests found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4 p-4 flex flex-col md:flex-row justify-between items-center">
    <!-- Info -->
    <div class="text-gray-600 mb-2 md:mb-0">
        Showing 
        <span class="font-semibold">{{ $guests->firstItem() ?? 0 }}</span> 
        to 
        <span class="font-semibold">{{ $guests->lastItem() ?? 0 }}</span> 
        of 
        <span class="font-semibold">{{ $guests->total() }}</span> guests
    </div>

    <!-- Pagination -->
    <nav class="inline-flex -space-x-px">
        {{-- Previous --}}
        @if($guests->onFirstPage())
            <span class="px-3 py-2 rounded-l-md border border-gray-300 bg-gray-200 text-gray-500 cursor-not-allowed">Previous</span>
        @else
            <a href="{{ $guests->previousPageUrl() }}" class="px-3 py-2 rounded-l-md border border-gray-300 bg-white hover:bg-blue-500 hover:text-white transition">Previous</a>
        @endif

        {{-- Page numbers with dots --}}
        @php
            $start = max($guests->currentPage() - 2, 1);
            $end = min($guests->currentPage() + 2, $guests->lastPage());
        @endphp

        @if($start > 1)
            <a href="{{ $guests->url(1) }}" class="px-3 py-2 border border-gray-300 bg-white hover:bg-blue-500 hover:text-white transition">1</a>
            @if($start > 2)
                <span class="px-3 py-2 border border-gray-300 bg-white text-gray-500">…</span>
            @endif
        @endif

        @for($page = $start; $page <= $end; $page++)
            @if($page == $guests->currentPage())
                <span class="px-3 py-2 border border-gray-300 bg-blue-500 text-white">{{ $page }}</span>
            @else
                <a href="{{ $guests->url($page) }}" class="px-3 py-2 border border-gray-300 bg-white hover:bg-blue-500 hover:text-white transition">{{ $page }}</a>
            @endif
        @endfor

        @if($end < $guests->lastPage())
            @if($end < $guests->lastPage() - 1)
                <span class="px-3 py-2 border border-gray-300 bg-white text-gray-500">…</span>
            @endif
            <a href="{{ $guests->url($guests->lastPage()) }}" class="px-3 py-2 border border-gray-300 bg-white hover:bg-blue-500 hover:text-white transition">{{ $guests->lastPage() }}</a>
        @endif

        {{-- Next --}}
        @if($guests->hasMorePages())
            <a href="{{ $guests->nextPageUrl() }}" class="px-3 py-2 rounded-r-md border border-gray-300 bg-white hover:bg-blue-500 hover:text-white transition">Next</a>
        @else
            <span class="px-3 py-2 rounded-r-md border border-gray-300 bg-gray-200 text-gray-500 cursor-not-allowed">Next</span>
        @endif
    </nav>
</div>


</div>
