@extends('layouts.app')

@section('title','Daftar Buku')

@section('content')
<h1>Daftar Buku</h1>
<a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>

<table class="table table-striped">
  <thead>
    <tr>
      <th>No</th><th>Cover</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($books as $index => $b)
    <tr>
      <td>{{ $books->firstItem() + $index }}</td>
      <td>
        @if($b->cover)
          <img src="{{ asset('storage/'.$b->cover) }}" width="80" alt="cover">
        @else
          <img src="https://via.placeholder.com/80x100?text=No+Cover" alt="no cover">
        @endif
      </td>
      <td>{{ $b->judul }}</td>
      <td>{{ $b->penulis }}</td>
      <td>{{ $b->tahun }}</td>
      <td>
        <a href="{{ route('buku.show', $b->id) }}" class="btn btn-sm btn-info">Detail</a>
        <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku?')">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $books->links() }}
@endsection