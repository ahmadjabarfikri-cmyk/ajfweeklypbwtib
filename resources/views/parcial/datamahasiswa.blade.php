@extends('layouts.backend')

@section('content')

    <div class="container text-center mt-4 mb-4">
        <h3>Data Mahasiswa</h3>  
    </div>
    <div class="border rounded overflow-hidden">
    <a href="/tambahmahasiswa" type="button" class="btn btn-success">tambah</a>
    @if (session('success'))
    <div class="alert theme-success" role="alert">
    <p>{{ session('success') }}</p>
    </div>
    @endif
     <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Nim</th>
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
            <td>{{ $loop->iteration }}</td>
            <td>{{ $data->nama }}</td>
            <td>{{ $data->nim }}</td>
            <td>{{ $data->prodi }}</td>
            <td>{{ $data->email }}</td>
            <td>{{ $data->nohp }}</td>
            <td>{{ $data->foto }}</td>
            <td>
                <a href="/tampildata/{{ $data->id }}" type="button" class="btn btn-primary">
                    Edit </a>

                <a href="/hapusdata/{{ $data->id }}" type="button" class="btn btn-danger" onclick="return confirm('yakin')">
                    Hapus </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center">
                Data mahasiswa belum tersedia.
            </td>
        </tr>
    @endforelse
</tbody>
  </table>
</div>

@endsection