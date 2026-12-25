@extends('layouts.backend')

@section('content')
    <div class="container">
        <h1>Data Mahasiswa</h1>
        <a href="/tambahmahasiswa" type="button" class="btn btn-success mt-4">Tambah Data</a>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('mahasiswa') }}" method="GET" class="mb-3">
          <div class="input-group mt-4">
            <input type="text" name="search" class="form-control" placeholder="Cari NIM/Nama ..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">Reset</a>
            @endif

          </div>
        </form>
        <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Nim</th>
      <th scope="col">Prodi</th>
      <th scope="col">Email</th>
      <th scope="col">No HP</th>
      <th scope="col">Foto</th>
      <th scope="col">Aksi</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ($datas as $data)
    <tr>
      <th scope="row">{{$datas->firstItem() + $loop->index }}</th>
      <td>{{ $data->Nama }}</td>
      <td>{{ $data->NIM }}</td>
      <td>{{ $data->Prodi }}</td>
      <td>{{ $data->email }}</td>
      <td>{{ $data->NoHP }}</td>
      <td>
        <img src="{{ asset($data->Foto) }}" alt="Foto {{ $data->Nama }}" width="60" height="60" class="object-fit-cover">
      </td>
      <td>
        <a href="{{ route('tampildata', $data) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('deletedata', $data->id) }}"
           class="btn btn-danger"
           data-confirm="Data {{ $data->Nama }} akan dihapus permanen, apakah anda yakin?"
           onclick="return confirm(this.dataset.confirm)">Hapus</a>
      </td>
    </tr>
    @endforeach
  </tbody>
        </table>
        {{ $datas->links() }}
    
    </div>
@endsection
