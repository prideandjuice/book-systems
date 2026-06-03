@extends('layouts.app')

@section('title', $book->title)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="fw-bold mb-0"><i class="bi bi-book-open me-2 text-primary"></i>Detail Buku</h4>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <div class="row g-4">

                    {{-- Cover --}}
                    <div class="col-md-4 text-center">
                        @if($book->cover_image_path)
                            <img src="{{ env('AWS_URL') }}/{{ $book->cover_image_path }}"
                                 alt="{{ $book->title }}"
                                 class="img-fluid rounded shadow"
                                 style="max-height: 320px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="height: 320px;">
                                <i class="bi bi-book text-secondary" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Detail --}}
                    <div class="col-md-8">
                        <span class="badge bg-primary mb-2">{{ $book->category->name }}</span>
                        <h3 class="fw-bold">{{ $book->title }}</h3>

                        <table class="table table-borderless table-sm mt-3">
                            <tr>
                                <td class="text-muted fw-semibold" style="width: 140px;">
                                    <i class="bi bi-person me-1"></i>Penulis
                                </td>
                                <td>{{ $book->author }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-building me-1"></i>Penerbit
                                </td>
                                <td>{{ $book->publisher }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-calendar me-1"></i>Tahun Terbit
                                </td>
                                <td>{{ $book->publication_year }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">
                                    <i class="bi bi-clock me-1"></i>Ditambahkan
                                </td>
                                <td>{{ $book->created_at->format('d M Y') }}</td>
                            </tr>
                        </table>

                        @if($book->description)
                            <h6 class="fw-semibold mt-3">Deskripsi</h6>
                            <p class="text-muted">{{ $book->description }}</p>
                        @endif

                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning text-white">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
