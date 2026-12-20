@props(['page', 'movies', 'hasNextPage'])

<nav id="movie-pagination"
     class="d-flex justify-content-center mt-4"
     aria-label="Movie pages">

    <ul class="pagination">

        @if ($page > 1)
            <li class="page-item">
                <a class="page-link"
                   href="{{ route('home', array_filter([
                       'page' => $page - 1,
                       'before' => $movies[0]->id ?? null
                   ])) }}">
                    Previous
                </a>
            </li>
        @endif

        <li class="page-item active">
            <span class="page-link"
                  id="movie-page-indicator"
                  data-page="{{ $page }}"
                  aria-current="page">
                Page {{ $page }}
            </span>
        </li>

        @if ($hasNextPage && count($movies))
            <li class="page-item">
                <a class="page-link"
                   href="{{ route('home', [
                       'page' => $page + 1,
                       'after' => $movies[count($movies) - 1]->id
                   ]) }}">
                    Next
                </a>
            </li>
        @endif

    </ul>

</nav>