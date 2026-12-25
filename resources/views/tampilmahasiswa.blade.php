@extends('layouts.backend')

@section('content')

<div class="text-center mt-5">
    <h2>Edit Data Mahasiswa</h2>
</div>
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card mt-5 mb-5">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('editmahasiswa', $data) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" name="Nama" required value="{{ old('Nama', $data->Nama) }}">
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" inputmode="numeric" class="form-control" id="nim" name="NIM" required value="{{ old('NIM', $data->NIM) }}">
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" class="form-control" id="prodi" name="Prodi" required value="{{ old('Prodi', $data->Prodi) }}">
                    </div>
                    <div class="mb-3">
                        <label for="nohp" class="form-label">No HP</label>
                        <input type="tel" class="form-control" id="nohp" name="NoHP" required value="{{ old('NoHP', $data->NoHP) }}">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required value="{{ old('email', $data->email) }}">
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Baru</label>
                        <input type="file" accept="image/*" name="foto" class="form-control" id="foto" aria-describedby="foto-help">
                        <div id="foto-help" class="form-text">Kosongkan jika ingin tetap memakai foto saat ini.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
