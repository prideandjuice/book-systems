@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-collection me-2 text-primary"></i>Katalog Buku</h4>
    <span class="text-muted small">{{ $books->total() }} buku ditemukan</span>
</div>

{{-- Form Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('books.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Cari Buku</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Judul atau penulis..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Tahun Terbit</label>
                    <select name="publication_year" class="form-select">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('publication_year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Grid Buku --}}
@if($books->count() > 0)
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4 mb-4">
        @foreach($books as $book)
            <div class="col">
                <div class="card h-100 book-card">
                    {{-- Cover Image --}}
                    @if($book->cover_image_path)
                        <img src="{{ env('AWS_URL') }}/{{ $book->cover_image_path }}"
                             alt="{{ $book->title }}"
                             class="card-cover card-img-top">
                    @else
                        <div class="card-img-top card-cover d-flex align-items-center justify-content-center bg-light">
                            <i class="bi bi-book text-secondary" style="font-size: 3rem;"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-primary bg-opacity-10 text-primary badge-category mb-2 align-self-start">
                            {{ $book->category->name }}
                        </span>
                        <h6 class="card-title fw-bold mb-1">{{ $book->title }}</h6>
                        <p class="text-muted small mb-1"><i class="bi bi-person me-1"></i>{{ $book->author }}</p>
                        <p class="text-muted small mb-3"><i class="bi bi-calendar me-1"></i>{{ $book->publication_year }}</p>

                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-warning flex-fill">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $books->links() }}
    </div>

@else
    <div class="text-center py-5">
        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
        <p class="text-muted mt-3">Tidak ada buku yang ditemukan.</p>
        <a href="{{ route('books.index') }}" class="btn btn-outline-primary btn-sm">Reset Filter</a>
    </div>
@endif

@endsection
