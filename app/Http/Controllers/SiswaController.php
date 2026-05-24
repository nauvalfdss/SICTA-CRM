<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = Siswa::OrderBy('nama_siswa', 'asc')->get();
        return view('backend.v_siswa.index', [
            'judul' => 'Data Siswa',
            'index' => $siswa
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $judul = "Tambah Data Siwa";
        $sumber = Siswa::SUMBER;
        $hasil = Siswa::HASIL;
        $respon = Siswa::RESPON;
        $status = Siswa::STATUS;
        $jenis_market = Siswa::JENIS;

        return view('backend.v_siswa.create', compact(
            'judul',
            'sumber',
            'hasil',
            'respon',
            'status',
            'jenis_market',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

        'tanggal_blasting' => 'required|date',
        'sumber' => 'required',
        'detail_data' => 'required|max:50',
        'informasi' => 'required|max:50',
        'nama_siswa' => 'required|max:50',
        'hp' => 'required|digits_between:10,15|unique:siswa,hp',            
        'hasil' => 'required',
        'respon' => 'required',
        'status' => 'required',
        'jenis_market' => 'nullable',
        'keterangan' => 'nullable|max:50'

        ]);

        Siswa::create($validated);


        return redirect()->route('backend.siswa.index')->with('success', 'Data berhasil tersimpan'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('backend.v_siswa.edit', [
            'judul' => 'Data Siswa',
            'edit' => $siswa,
            'sumber' => Siswa::SUMBER,
            'hasil' => Siswa::HASIL,
            'respon' => Siswa::RESPON,
            'status' => Siswa::STATUS,
            'jenis_market' => Siswa::JENIS
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
        'tanggal_blasting' => 'required|date',
        'sumber' => 'required',
        'detail_data' => 'required|max:50',
        'informasi' => 'required|max:50',
        'nama_siswa' => 'required|max:50',
        'hp' => 'required|digits_between:10,15|unique:siswa,hp,' . $id,
        'hasil' => 'required',
        'respon' => 'required',
        'status' => 'required',
        'jenis_market' => 'nullable',
        'keterangan' => 'nullable|max:50'
    ]);

     $validated['user_id'] = Auth::user()->id;
     $siswa->update($validated);

     return redirect()->route('backend.siswa.index')->with('success', 'Data berhasil diperbarui');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Siswa::findOrFail($id); 
        $user->delete(); 
        return redirect()->route('backend.siswa.index')->with('success', 'Data berhasil dihapus');
    }
}
