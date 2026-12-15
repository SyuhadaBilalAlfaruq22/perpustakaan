@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Detail Buku
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" class="img-fluid rounded shadow-sm">
                    @else
                        <img src="https://via.placeholder.com/80x100?text=No+Cover" class="img-fluid rounded shadow-sm">
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tr><th width="30%">Judul</th><td>{{ $book->judul }}</td></tr>
                        <tr><th>Penulis</th><td>{{ $book->penulis }}</td></tr>
                        <tr><th>Tahun Terbit</th><td>{{ $book->tahun }}</td></tr>
                    </table>
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection