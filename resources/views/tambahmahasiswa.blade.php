@extends('layouts.backend')

@section('content')

    <div class="container text-center mt-4 mb-4">
        <h3>Tambah Data Mahasiswa</h3>  
    </div>
    <div class="row justify-content-center"></div>
    <div class="col-6"></div>
    <div class="card mb-4" style="max-width: 720px"></div>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="/insertmahasiswa" enctype="multipart/form-data">
              @csrf
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">nama</label>
    <input type="text" class="form-control" id="nama"
    name="nama">
  </div>
  <div class="mb-3">
    <label for="nim" class="form-label">nim</label>
    <input type="text" class="form-control" id="nim" name="nim">
  </div>
  <div class="mb-3">
    <label for="prodi" class="form-label">prodi</label>
    <input type="text" class="form-control" id="prodi" name="prodi">
  </div>
    <div class="mb-3">
    <label for="email" class="form-label">email</label>
    <input type="email" class="form-control" id="email" name="email">
  </div>
    <div class="mb-3">
    <label for="nohp" class="form-label">nohp</label>
    <input type="number" class="form-control" id="nohp" name="nohp">
  </div>
    </div>
    <div class="mb-3">
    <label for="foto" class="form-label">foto</label>
    <input type="text" class="form-control" id="foto" name="foto">
  </div>
  <button type="submit" class="btn-solid theme-primary">Submit</button>
</form>
                </div>
            </div>
        </div>
    </div>
@endsection