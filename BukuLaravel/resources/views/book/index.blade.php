@extends('layout.master')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold text-primary">Data Buku</h4>
            <div class="d-flex gap-2">
                {{-- Form Search --}}
                <form action="{{ route('book.search') }}" method="GET" class="d-flex">
                    <input type="text" name="kata" class="form-control form-control-sm me-1"
                        placeholder="Cari judul/penulis..." style="width: 200px;">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
                </form>
                <a href="{{ route('book.create') }}" class="btn btn-primary btn-sm">+ Tambah Buku</a>
            </div>
        </div>
        <div class="card-body">
            {{-- TUGAS 1: Flash Message setelah Tambah / Edit / Hapus --}}
            @if(session('pesan'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('pesan') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle border">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Harga</th>
                            <th>Tgl. Terbit</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td class="fw-semibold">{{ $book->judul }}</td>
                            <td>{{ $book->penulis }}</td>
                            <td>Rp {{ number_format($book->harga, 0, ',', '.') }}</td>
                            <td>{{ $book->tgl_terbit ? \Carbon\Carbon::parse($book->tgl_terbit)->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('book.edit', $book->id) }}" class="btn btn-warning btn-sm me-1 text-white">Edit</a>
                                <form action="{{ route('book.destroy', $book->id) }}" method="post" class="d-inline">
                                    @csrf
                                    <button onclick="return confirm('Yakin mau dihapus?')" type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- MODUL (Pagination): Menampilkan link halaman --}}
            <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                <small class="text-muted">
                    Menampilkan {{ $books->firstItem() }}-{{ $books->lastItem() }} dari {{ $books->total() }} data
                </small>
                {{ $books->onEachSide(0)->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
