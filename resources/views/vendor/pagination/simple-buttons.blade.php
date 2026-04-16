
@if ($paginator->hasPages())
    <div id="properties-pagination" class="flex justify-center mt-6 space-x-2" style="gap: 10px;">
        
        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())
            <button class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-400 border opacity-50 cursor-not-allowed" disabled>
                Prev
            </button>
        @else
            <button data-page="{{ $paginator->currentPage() - 1 }}" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-700 border hover:bg-gray-100">
                Prev
            </button>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-3 py-1">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button class="px-3 py-1 rounded-md text-sm font-medium text-white" style="background-color:#00009f;" aria-current="page">
                            {{ $page }}
                        </button>
                    @else
                        <button data-page="{{ $page }}" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-700 border hover:bg-gray-100">
                            {{ $page }}
                        </button>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page --}}
        @if ($paginator->hasMorePages())
            <button data-page="{{ $paginator->currentPage() + 1 }}" class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-700 border hover:bg-gray-100">
                Next
            </button>
        @else
            <button class="px-3 py-1 rounded-md text-sm font-medium bg-white text-gray-400 border opacity-50 cursor-not-allowed" disabled>
                Next
            </button>
        @endif
    </div>
@endif
