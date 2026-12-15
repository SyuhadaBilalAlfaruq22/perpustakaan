@extends('layouts.app')

@section('content')
<h2>Edit Buku</h2>
<form action="{{ route('buku.update', $book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ old('judul', $book->judul) }}">
        @error('judul') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $book->penulis) }}">
        @error('penulis') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Penerbit</label>
        <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $book->penerbit) }}">
    </div>

    <div class="mb-3">
        <label>Tahun</label>
        <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $book->tahun) }}">
    </div>

    <div class="mb-3">
        <label>Cover (jpg/png)</label>
        <input type="file" name="cover" class="form-control">
        @error('cover') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-success">Simpan</button>
</form>
@endsection