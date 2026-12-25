<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $datas = Mahasiswa::when($search, function ($query, $search) {
            return $query->where('nim', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('nohp', 'like', "%{$search}%")
                ->orWhere('prodi', 'like', "%{$search}%");
        })->latest()->paginate(5)->withQueryString();

        return view('parcial.datamahasiswa', compact('datas', 'search'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
{
    $data = $this->validasi($request);
    unset($data['foto']);

    $mahasiswa = new Mahasiswa($data);

    if ($request->hasFile('foto')) {
        $mahasiswa->foto = $this->simpanFoto($request); // tulis nama foto
    }

    $mahasiswa->save();

    return redirect()->route('mahasiswa')->with('success', 'Data berhasil ditambahkan');
}
    public function getmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampildata', compact('data'));
    }

    // menyimpan hasil edit
    public function editdata(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($mahasiswa->foto);
            $data['foto'] = $this->simpanFoto($request);
        }

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa')->with('success', 'Data berhasil diedit');
    }

    public function hapusdata($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $this->hapusFoto($mahasiswa->foto);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data berhasil dihapus');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nama'  => 'required',
            'nim'   => 'required',
            'prodi' => 'required',
            'email' => 'required|email',
            'nohp'  => 'required',
            'foto'  => 'nullable|image|max:2048',
        ]);
    }

    private function simpanFoto(Request $request)
    {
        $file = $request->file('foto');
        $namaFile = $file->hashName();
        $file->move(public_path('images'), $namaFile);

        return $namaFile;
    }

    private function hapusFoto($namaFile)
    {
        if ($namaFile) {
            File::delete(public_path('images/' . $namaFile));
        }
    }
}