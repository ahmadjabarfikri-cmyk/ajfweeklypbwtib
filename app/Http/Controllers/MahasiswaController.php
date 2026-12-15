<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('parcial.datamahasiswa', compact('datas'));
    }
    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }
    public function insertmahasiswa(Request $request)
    {
       mahasiswa::create($request->all());

       return redirect()->route('mahasiswa')->with('success', 'data berhasil ditambahkan');
    }

    public function getmahasiswa($id)
    {
        $data=Mahasiswa::findOrFail($id);
        
        return view('tampildata',compact('data'));
    }

    public function editdata(request $request, $id)
    {
        $data=Mahasiswa::findOrFail($id);

        $data->update($request->all());

        return redirect()->route('mahasiswa')->with('success', 'data berhasil diedit');
    }

    public function hapusdata(request $request, $id)
    {
        $data=Mahasiswa::findOrFail($id);

        $data->delete($request->all());
        
        return redirect()->route('mahasiswa')->with('success', 'data berhasil dihapus');
    }
}