@props(['paginator'])

<nav aria-label="..."  @class(['bottom-pagination', 'd-none' => $paginator->perPage() >= $paginator->total()])>
    <ul class="pagination justify-content-center gap-3">

        @if (!$paginator->onFirstPage())
        <li class="page-item"> <a class="page-link rounded-circle" href="{{ request()->fullUrlWithQuery(['page' => $paginator->currentPage() - 1]) }}"><i class="fa-solid fa-arrow-left"></i></a> </li>
        @endif

        @foreach ($paginator->links()->elements as $element)

        @if (is_string($element))
        <li class="page-item disabled"> <span class="page-link rounded-circle">{{ $element }}</span> </li> {{-- "Three Dots" Separator --}}
        @endif

        @if (is_array($element))
        @foreach ($element as $page => $url)
        <li class="page-item"> <a @class(['page-link rounded-circle', 'active-pagination'=> $page == $paginator->currentPage()]) href="{{ request()->fullUrlWithQuery(['page' => $page]) }}">{{ $page }}</a> </li>
        @endforeach
        @endif

        @endforeach

        @if ($paginator->hasMorePages())
        <li class="page-item"> <a class="page-link rounded-circle" href="{{ request()->fullUrlWithQuery(['page' => $paginator->currentPage() + 1]) }}"><i class="fa-solid fa-arrow-right"></i></a> </li>
        @endif

    </ul>
</nav>
