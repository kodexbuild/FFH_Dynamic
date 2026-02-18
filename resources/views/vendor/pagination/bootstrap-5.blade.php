@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between align-items-center flex-column flex-md-row gap-3">
        {{-- Mobile View --}}
        <div class="d-flex justify-content-between w-100 d-sm-none">
            <div class="d-flex align-items-center">
                <p class="small text-muted mb-0">
                    <span class="fw-semibold">{{ $paginator->firstItem() ?? 0 }}</span>-<span class="fw-semibold">{{ $paginator->lastItem() ?? 0 }}</span>
                    of <span class="fw-semibold">{{ $paginator->total() }}</span>
                </p>
            </div>
            <div>
                <ul class="pagination pagination-sm mb-0">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link px-3">
                                <i class="fas fa-chevron-left fa-xs"></i>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link px-3" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                                <i class="fas fa-chevron-left fa-xs"></i>
                            </a>
                        </li>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link px-3" href="{{ $paginator->nextPageUrl() }}" rel="next">
                                <i class="fas fa-chevron-right fa-xs"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link px-3">
                                <i class="fas fa-chevron-right fa-xs"></i>
                            </span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Desktop View --}}
        <div class="d-none d-sm-flex justify-content-end w-100 align-items-center">
            {{-- Results Info --}}
            {{-- <div class="d-flex align-items-center">
                <p class="small text-muted mb-0">
                    Showing
                    <span class="fw-semibold text-dark">{{ $paginator->firstItem() ?? 0 }}</span>
                    to
                    <span class="fw-semibold text-dark">{{ $paginator->lastItem() ?? 0 }}</span>
                    of
                    <span class="fw-semibold text-dark">{{ $paginator->total() }}</span>
                    results
                </p>
            </div> --}}

            {{-- Pagination Controls --}}
            <div class="d-flex align-items-center gap-2">
                {{-- Previous Page Button --}}
                @if ($paginator->onFirstPage())
                    <button class="btn btn-outline-secondary btn-sm px-3 disabled" aria-disabled="true">
                        <i class="fas fa-chevron-left me-1"></i>
                        Previous
                    </button>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline-primary btn-sm px-3" rel="prev">
                        <i class="fas fa-chevron-left me-1"></i>
                        Previous
                    </a>
                @endif

                {{-- Page Numbers --}}
                <ul class="pagination pagination-sm mb-0 mx-2">
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link bg-primary border-primary">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link text-dark" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </ul>

                {{-- Next Page Button --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline-primary btn-sm px-3" rel="next">
                        Next
                        <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                @else
                    <button class="btn btn-outline-secondary btn-sm px-3 disabled" aria-disabled="true">
                        Next
                        <i class="fas fa-chevron-right ms-1"></i>
                    </button>
                @endif
            </div>
        </div>
    </nav>

    {{-- Additional Mobile Info --}}
    <div class="d-sm-none mt-2 text-center">
        <p class="small text-muted mb-0">
            Page <span class="fw-semibold">{{ $paginator->currentPage() }}</span>
            of <span class="fw-semibold">{{ $paginator->lastPage() }}</span>
        </p>
    </div>
@else
    {{-- No Pagination Needed --}}
    <div class="d-flex justify-content-between align-items-center">
        <p class="small text-muted mb-0">
            Showing all <span class="fw-semibold">{{ $paginator->total() }}</span> results
        </p>
    </div>
@endif
