{{-- resources/views/vendor/pagination/default.blade.php --}}
@if ($paginator->hasPages())
<nav class="flex items-center gap-2 flex-wrap mt-4">
    @if ($paginator->onFirstPage())
        <span class="px-4 py-2 rounded-xl text-xs font-medium opacity-30 cursor-not-allowed"
              style="border:1px solid rgba(139,92,246,.2); color:rgba(226,213,255,.6);">← Anterior</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           class="px-4 py-2 rounded-xl text-xs font-medium no-underline transition hover:bg-white/8"
           style="border:1px solid rgba(139,92,246,.2); color:rgba(226,213,255,.7);">← Anterior</a>
    @endif

    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="px-2 text-xs" style="color:rgba(226,213,255,.4);">{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="w-9 h-9 flex items-center justify-center rounded-xl text-xs font-semibold text-white cursor-default"
                          style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">{{ $page }}</span>
                @else
                    <a href="{{ $url }}"
                       class="w-9 h-9 flex items-center justify-center rounded-xl text-xs font-medium no-underline transition hover:bg-white/8"
                       style="border:1px solid rgba(139,92,246,.2); color:rgba(226,213,255,.6);">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           class="px-4 py-2 rounded-xl text-xs font-medium no-underline transition hover:bg-white/8"
           style="border:1px solid rgba(139,92,246,.2); color:rgba(226,213,255,.7);">Próximo →</a>
    @else
        <span class="px-4 py-2 rounded-xl text-xs font-medium opacity-30 cursor-not-allowed"
              style="border:1px solid rgba(139,92,246,.2); color:rgba(226,213,255,.6);">Próximo →</span>
    @endif
</nav>
@endif
