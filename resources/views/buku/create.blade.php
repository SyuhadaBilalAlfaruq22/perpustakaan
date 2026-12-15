@extends('layouts.app')

@section('content')
<h2>Tambah Buku</h2>
<form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control">
        @error('judul') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control">
        @error('penulis') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Penerbit</label>
        <input type="text" name="penerbit" class="form-control">
        @error('penerbit') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Tahun</label>
        <input type="text" name="tahun" class="form-control">
        @error('tahun') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Cover (jpg/png)</label>
        <input type="file" name="cover" class="form-control">
        @error('cover') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection