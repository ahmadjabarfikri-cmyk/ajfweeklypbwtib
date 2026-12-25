@extends('layouts.backend')

@section('content')

<div class="container text-center mt-4 mb-4">
    <h3>Tambah Data Mahasiswa</h3>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert theme-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/insertmahasiswa" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                   value="{{ old('nama') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim"
                                   value="{{ old('nim') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" class="form-control" id="prodi" name="prodi"
                                   value="{{ old('prodi') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nohp" class="form-label">No. HP</label>
                            <input type="tel" class="form-control" id="nohp" name="nohp"
                                   value="{{ old('nohp') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto"
                                   accept="image/*">
                        </div>

                        <button type="submit" class="btn-solid theme-primary">Simpan</button>
                        <a href="{{ route('mahasiswa') }}" class="btn-outline theme-secondary">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection