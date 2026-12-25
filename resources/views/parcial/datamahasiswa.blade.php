@extends('layouts.backend')

@section('content')

<div class="container text-center mt-4 mb-4">
    <h3>Data Mahasiswa</h3>
</div>

<div class="container border rounded p-3">
    <a href="/tambahmahasiswa" class="btn btn-success">Tambah</a>

    @if (session('success'))
        <div class="alert alert-success mt-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('mahasiswa') }}" method="GET" class="mb-3">
        <div class="input-group mt-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari NIM/Nama/...">
            <button type="submit" class="btn btn-primary">Cari</button>

            @if (request('search'))
                <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle mb-3">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No. HP</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($datas as $data)
                    <tr>
                        <th scope="row">{{ $datas->firstItem() + $loop->index }}</th>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td>
                            <img src="{{ asset('images/' . $data->foto) }}"
                                 alt="Foto {{ $data->nama }}" width="80" height="80" style="object-fit: cover;" class="rounded">
                        </td>
                        <td>
                            <a href="/tampildata/{{ $data->id }}" class="btn btn-primary">Edit</a>
                            <a href="/hapusdata/{{ $data->id }}" class="btn btn-danger"
                               onclick="return confirm('Data ' + {{ Js::from($data->nama) }} + ' akan hilang, yakin?')">Hapus</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Data mahasiswa belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $datas->withQueryString()->links() }}
</div>

@endsection