@props(['action', 'value' => '', 'placeholder', 'createUrl' => null, 'createLabel' => null])

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    @if ($createUrl)
        <a class="btn btn-primary flex-shrink-0" href="{{ $createUrl }}">{{ $createLabel }}</a>
    @endif

    <form action="{{ $action }}" method="GET" role="search"
          class="col-12 col-md-auto d-flex flex-wrap align-items-center gap-2 ms-auto">
        <label class="visually-hidden" for="admin-table-search">Cari data</label>
        <input class="form-control w-auto flex-grow-1" id="admin-table-search" name="search" type="search"
               value="{{ $value }}" placeholder="{{ $placeholder }}" size="30">
        <button class="btn btn-outline-primary" type="submit">
            <i class="bi bi-search me-1" aria-hidden="true"></i>Cari
        </button>
        @if ($value !== '')
            <a class="btn btn-outline-secondary" href="{{ $action }}">Reset</a>
        @endif
    </form>
</div>
